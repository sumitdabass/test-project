<?php
/**
 * form-gates.php — pure helper functions for the enquiry-form spam gates.
 * Plain function library: no side effects on include.
 */

if (!function_exists('ipu_gated_lead')) {
    /**
     * Scalar-safe raw lead fields from $_POST for the spam-gate paths (before validation).
     * Each field is capped at 200 characters so a bot cannot bloat the fallback file.
     */
    function ipu_gated_lead(array $post, array $server = []): array {
        $cut = static fn(string $v): string => function_exists('mb_substr') ? mb_substr($v, 0, 200, 'UTF-8') : substr($v, 0, 200);
        $lead = [];
        foreach (['name', 'phone', 'email', 'course'] as $k) {
            $lead[$k] = $cut(is_string($post[$k] ?? null) ? trim($post[$k]) : '');
        }
        $lead['source'] = $cut(is_string($post['page_url'] ?? null) ? $post['page_url'] : (string)($server['HTTP_REFERER'] ?? ''));
        return $lead;
    }
}

if (!function_exists('ipu_window_hit')) {
    /**
     * Sliding-window counter kept in one small file, read and written under a single lock so
     * parallel requests cannot slip past it. Returns true and records the hit while fewer than
     * $max hits fall inside the last $window seconds; otherwise false (nothing recorded).
     * If the file cannot be opened it returns $on_error.
     */
    function ipu_window_hit(string $file, int $now, int $window, int $max, bool $on_error = true): bool {
        $dir = dirname($file);
        if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
        $fh = @fopen($file, 'c+');
        if ($fh === false) { return $on_error; }
        $ok = $on_error;
        if (flock($fh, LOCK_EX)) {
            $hits = array_filter(array_map('intval', explode(',', (string)stream_get_contents($fh))), fn($t) => $t > $now - $window);
            $ok = count($hits) < $max;
            if ($ok) {
                $hits[] = $now;
                ftruncate($fh, 0); rewind($fh); fwrite($fh, implode(',', $hits)); fflush($fh);
            }
            flock($fh, LOCK_UN);
        }
        fclose($fh);
        return $ok;
    }
}

if (!function_exists('ipu_ip_key')) {
    /** One visitor = one IPv4 address, or one IPv6 /64 (a single IPv6 line owns the whole /64). */
    function ipu_ip_key(string $ip): string {
        $bin = @inet_pton($ip);
        return ($bin !== false && strlen($bin) === 16) ? bin2hex(substr($bin, 0, 8)) . '::/64' : $ip;
    }
}

if (!function_exists('ipu_ip_rate_limited')) {
    /**
     * Per-IP limiter shared by the form handlers: max 20 hits per 10 minutes and 150 a day.
     * Set for sharing: the site is IPv4 only, so a college Wi-Fi or a mobile network can put many
     * students behind one address. Peak season is about 1,000 enquiries a day (owner, 2026-12-28).
     * Returns true when the IP is already over the limit (nothing recorded);
     * otherwise records this hit and returns false. An empty IP is never limited.
     */
    function ipu_ip_rate_limited(string $dir, string $ip, int $now): bool {
        if ($ip === '') { return false; }
        // Old counters are useless after a day: clear them now and then.
        if (mt_rand(1, 50) === 1) {
            foreach (glob($dir . '/rate-*.txt') ?: [] as $f) {
                if ((int)@filemtime($f) < time() - 90000) { @unlink($f); }
            }
        }
        $file = $dir . '/rate-' . hash('sha256', ipu_ip_key($ip));
        return !ipu_window_hit($file . '.txt', $now, 600, 20) || !ipu_window_hit($file . '-day.txt', $now, 86400, 150);
    }
}

if (!function_exists('ipu_site_flooded')) {
    /**
     * Ceiling on enquiries delivered from the whole site: 400 an hour and 3,000 a day. Peak season is
     * about 1,000 a day (owner, 2026-12-28), so only a bot using many addresses reaches it. True = hold this lead.
     */
    function ipu_site_flooded(string $dir, int $now): bool {
        return !ipu_window_hit($dir . '/site-hour.txt', $now, 3600, 400)
            || !ipu_window_hit($dir . '/site-day.txt', $now, 86400, 3000);
    }
}

if (!function_exists('ipu_hold_lead')) {
    /**
     * A lead over a limit is held, never dropped: saved to the fallback file, and the owner is
     * mailed a "[CHECK: <tag>]" copy (at most 20 an hour, so a flood cannot fill the inbox).
     * Leads without a valid mobile are not kept: nobody could call them back.
     */
    function ipu_hold_lead(array $lead, string $tag, string $private_dir, ?int $now = null): void {
        $now = $now ?? time();
        if (ipu_normalize_phone((string)($lead['phone'] ?? '')) === null) { return; }
        lead_fallback_save($lead, str_replace('-', '_', $tag));
        if (ipu_window_hit($private_dir . '/held-mails.txt', $now, 3600, 20, false)) {
            ipu_send_check_mail($lead, $tag, $now);
        }
    }
}

if (!function_exists('ipu_post_text')) {
    /** One posted field as trimmed text of at most $max characters; arrays and broken UTF-8 become ''. */
    function ipu_post_text(array $post, string $key, int $max = 200): string {
        $v = $post[$key] ?? '';
        if (!is_string($v) || preg_match('//u', $v) !== 1) { return ''; }
        $v = trim($v);
        return trim(function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max));
    }
}

if (!function_exists('ipu_check_mail_allowed')) {
    /** Site-wide cap on "[CHECK: ...]" mails: at most $cap per rolling hour. Records the send when allowed. */
    function ipu_check_mail_allowed(string $dir, int $now, int $cap = 20): bool {
        return ipu_window_hit($dir . '/check-mails.txt', $now, 3600, $cap, false);
    }
}

if (!function_exists('ipu_mail_gated_lead')) {
    /**
     * Mail a lead that a spam gate held back, with a "[CHECK: <tag>]" subject, so a
     * false positive is seen the same day. No Sheet row, no conversion flag.
     * Every call records a hit on the per-IP limiter. Mail goes out only
     * when that limit is not exceeded, the phone normalises to a valid mobile, and the
     * site-wide cap (20 / hour) allows it. Returns whether mail() was called and succeeded.
     */
    function ipu_mail_gated_lead(array $lead, string $tag, string $private_dir, string $ip, ?int $now = null): bool {
        $now = $now ?? time();
        // Every gated submit counts as a hit on the per-IP limiter, mailed or not.
        if (ipu_ip_rate_limited($private_dir, $ip, $now)) { return false; }
        $phone = function_exists('ipu_normalize_phone') ? ipu_normalize_phone((string)($lead['phone'] ?? '')) : null;
        if ($phone === null) { return false; }
        if (!ipu_check_mail_allowed($private_dir, $now)) { return false; }
        return ipu_send_check_mail($lead, $tag, $now);
    }
}

if (!function_exists('ipu_send_check_mail')) {
    /** The "[CHECK: <tag>]" mail itself. Callers apply their own cap first. */
    function ipu_send_check_mail(array $lead, string $tag, int $now): bool {
        $phone = ipu_normalize_phone((string)($lead['phone'] ?? ''));
        $c = static fn($v) => str_replace(["\r", "\n"], ' ', (string)$v);
        $body = "Held by the spam gate '" . $c($tag) . "'. Check before calling; this lead is NOT in the Sheet.\r\n\r\n"
              . "Name: " . $c($lead['name'] ?? '') . "\r\n"
              . "Phone: " . $phone . "\r\n"
              . "Email: " . $c($lead['email'] ?? '') . "\r\n"
              . "Course: " . $c($lead['course'] ?? '') . "\r\n"
              . "Source: " . $c($lead['source'] ?? '') . "\r\n"
              . "Time: " . date('Y-m-d H:i:s', $now) . "\r\n";
        return @mail(
            "sumitdabass@gmail.com,sonamdabas222@gmail.com",
            "[CHECK: " . $c($tag) . "] New Enquiry: " . $c($lead['name'] ?? '') . " - " . $c($lead['course'] ?? ''),
            $body,
            "From: noreply@ipu.co.in\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=utf-8\r\n"
        );
    }
}

if (!function_exists('ipu_effective_loaded_at')) {
    /**
     * Pick the "form loaded at" timestamp the time gate should trust.
     * The server-side session value (server clock) wins whenever it is usable;
     * a client clock running ahead must not gate a real lead. The client-posted
     * value is used only without a session value, and only when it is not in
     * the future and not older than 24h. Otherwise 0 (gate skipped).
     */
    function ipu_effective_loaded_at(int $posted, int $session, int $now): int {
        if ($session > 0 && $session <= $now) {
            return $session;
        }
        if ($posted > 0 && $posted <= $now && ($now - $posted) <= 86400) {
            return $posted;
        }
        return 0;
    }
}

if (!function_exists('ipu_safe_return_path')) {
    /**
     * Same-site path a failed submission may be sent back to. Accepts only a
     * root-relative path ("/x.php?a=b"); anything protocol-relative ("//", "/\"),
     * absolute (scheme/host) or containing control characters (CRLF header
     * injection) collapses to "/".
     */
    function ipu_safe_return_path(string $page_url): string {
        if ($page_url === '' || $page_url[0] !== '/') {
            return '/';
        }
        if (strlen($page_url) > 1 && ($page_url[1] === '/' || $page_url[1] === '\\')) {
            return '/';
        }
        if (preg_match('/[\x00-\x1F\x7F]/', $page_url)) {
            return '/';
        }
        $parts = parse_url($page_url);
        if ($parts === false || isset($parts['scheme']) || isset($parts['host'])) {
            return '/';
        }
        return $page_url;
    }
}

if (!function_exists('ipu_form_error_message')) {
    /** Whitelisted user-facing message for a ?form_error= code; '' for anything else. */
    function ipu_form_error_message(?string $code): string {
        $messages = [
            'fields' => 'Please fill in Name, Phone and Course.',
            'phone'  => 'Please enter a valid 10-digit mobile number.',
            'email'  => 'Please enter a valid email address.',
        ];
        return ($code !== null && isset($messages[$code])) ? $messages[$code] : '';
    }
}

if (!function_exists('ipu_form_error_redirect')) {
    /**
     * Redirect target for a failed submission: the submitting page (validated by
     * ipu_safe_return_path) with any previous form_error param replaced, plus
     * ?form_error=<code>#enquiry-form. Unknown codes fall back to "fields".
     */
    function ipu_form_error_redirect(string $page_url, string $code): string {
        if (ipu_form_error_message($code) === '') {
            $code = 'fields';
        }
        $path = ipu_safe_return_path($page_url);
        $path = explode('#', $path, 2)[0];
        [$base, $query] = array_pad(explode('?', $path, 2), 2, '');
        $kept = [];
        foreach ($query === '' ? [] : explode('&', $query) as $pair) {
            if ($pair === '') { continue; }
            $key = urldecode(explode('=', $pair, 2)[0]);
            if ($key === 'form_error' || strpos($key, 'form_error[') === 0) { continue; }
            $kept[] = $pair;
        }
        $kept[] = 'form_error=' . $code;
        return ($base === '' ? '/' : $base) . '?' . implode('&', $kept) . '#enquiry-form';
    }
}

if (!function_exists('ipu_strip_form_error')) {
    /** The lead's source URL without any form_error param left by a failed first attempt. */
    function ipu_strip_form_error(string $url): string {
        $hash = '';
        if (($h = strpos($url, '#')) !== false) { $hash = substr($url, $h); $url = substr($url, 0, $h); }
        if (strpos($url, '?') === false) { return $url . $hash; }
        [$base, $query] = explode('?', $url, 2);
        $kept = [];
        foreach (explode('&', $query) as $pair) {
            if ($pair === '') { continue; }
            $key = urldecode(explode('=', $pair, 2)[0]);
            if ($key === 'form_error' || strpos($key, 'form_error[') === 0) { continue; }
            $kept[] = $pair;
        }
        if ($hash === '#enquiry-form') { $hash = ''; }
        return $base . ($kept ? '?' . implode('&', $kept) : '') . $hash;
    }
}

if (!function_exists('ipu_page_form_error')) {
    /**
     * Message for a form's error slot: the page-level $form_error from
     * form-handler.php wins; otherwise the whitelisted ?form_error= code.
     */
    function ipu_page_form_error(?string $page_error = null): string {
        if ($page_error !== null && $page_error !== '') {
            return $page_error;
        }
        $code = $_GET['form_error'] ?? null;
        return ipu_form_error_message(is_string($code) ? $code : null);
    }
}
