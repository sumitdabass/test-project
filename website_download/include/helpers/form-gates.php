<?php
/**
 * form-gates.php — pure helper functions for the enquiry-form spam gates.
 * Plain function library: no side effects on include.
 */

if (!function_exists('ipu_effective_loaded_at')) {
    /**
     * Pick the "form loaded at" timestamp the time gate should trust.
     * The client-posted value is used only when it is not in the future and
     * not older than 24h (a skewed client clock must not block real leads);
     * otherwise the server-side session value; otherwise 0 (gate skipped).
     */
    function ipu_effective_loaded_at(int $posted, int $session, int $now): int {
        if ($posted > 0 && $posted <= $now && ($now - $posted) <= 86400) {
            return $posted;
        }
        if ($session > 0 && $session <= $now) {
            return $session;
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
