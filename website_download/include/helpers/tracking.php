<?php
/**
 * tracking.php — lead attribution (gclid / UTM) and enhanced-conversion helpers.
 * Plain function library: no side effects on include.
 *
 * The hidden inputs are rendered EMPTY (pages are edge-cached, and the query string is
 * never echoed); assets/js/app.js fills them from the URL, the _gcl_aw cookie or the
 * first-touch copy in sessionStorage.
 */

if (!defined('IPU_TRACKING_FIELDS')) {
    define('IPU_TRACKING_FIELDS', ['gclid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term']);
}

if (!function_exists('ipu_tracking_inputs')) {
    /** Echo the five hidden attribution inputs for an enquiry form. */
    function ipu_tracking_inputs(): void {
        foreach (IPU_TRACKING_FIELDS as $k) {
            echo '<input type="hidden" name="' . $k . '" value="">' . "\n";
        }
    }
}

if (!function_exists('ipu_tracking_clean')) {
    /** Strip control chars (incl. CR/LF), trim, cap at 200 chars, HTML-escape. Non-strings → ''. */
    function ipu_tracking_clean($v): string {
        if (!is_string($v)) { return ''; }
        $v = preg_replace('/[\x00-\x1F\x7F]/u', '', $v);
        if ($v === null) { return ''; }                       // invalid UTF-8
        $v = trim($v);
        $v = function_exists('mb_substr') ? mb_substr($v, 0, 200, 'UTF-8') : substr($v, 0, 200);
        return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('ipu_tracking_fields')) {
    /**
     * Sanitised gclid + utm_* from the POST. A field left empty by the form (JS off or blocked)
     * falls back to the same parameter in $fallback_url's query (the posted page_url).
     */
    function ipu_tracking_fields(array $post, string $fallback_url = ''): array {
        $q = [];
        $query = parse_url($fallback_url, PHP_URL_QUERY);
        if (is_string($query) && $query !== '') { parse_str($query, $q); }
        $out = [];
        foreach (IPU_TRACKING_FIELDS as $k) {
            $v = ipu_tracking_clean($post[$k] ?? '');
            if ($v === '') { $v = ipu_tracking_clean($q[$k] ?? ''); }
            $out[$k] = $v;
        }
        return $out;
    }
}

if (!function_exists('ipu_sheet_safe')) {
    /**
     * Spreadsheet formula-injection guard for values sent to the Google Sheet (not for mail):
     * a value starting with = + - @ (or tab / CR) gets a leading single quote, so Sheets stores it as text.
     */
    function ipu_sheet_safe($v) {
        if (!is_string($v) || $v === '') { return $v; }
        return strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v;
    }
}

if (!function_exists('ipu_sheet_safe_row')) {
    /** ipu_sheet_safe() on every value of a Sheet payload row. */
    function ipu_sheet_safe_row(array $row): array {
        return array_map('ipu_sheet_safe', $row);
    }
}

if (!function_exists('ipu_tracking_mail_lines')) {
    /** "GCLID: …" and "UTM: source=… | medium=…" lines (CRLF-terminated), each only when non-empty. */
    function ipu_tracking_mail_lines(array $t): string {
        $lines = '';
        if (($t['gclid'] ?? '') !== '') { $lines .= "GCLID: {$t['gclid']}\r\n"; }
        $utm = [];
        foreach (['source', 'medium', 'campaign', 'term'] as $k) {
            if (($t["utm_$k"] ?? '') !== '') { $utm[] = "$k=" . $t["utm_$k"]; }
        }
        if ($utm) { $lines .= 'UTM: ' . implode(' | ', $utm) . "\r\n"; }
        return $lines;
    }
}

if (!function_exists('ipu_e164_phone')) {
    /** +91XXXXXXXXXX for a valid Indian mobile (any accepted typed form), else ''. */
    function ipu_e164_phone(string $phone): string {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && strncmp($digits, '91', 2) === 0) { $digits = substr($digits, 2); }
        elseif (strlen($digits) === 11 && $digits[0] === '0') { $digits = substr($digits, 1); }
        return preg_match('/^[6-9]\d{9}$/', $digits) ? '+91' . $digits : '';
    }
}

if (!function_exists('ipu_enhanced_user_data')) {
    /**
     * SHA-256 hashed user data for Google Ads enhanced conversions, using Google's documented
     * pre-hashed keys. Email is trimmed + lower-cased (and, for gmail.com / googlemail.com, loses the dots
     * in its local part), phone is E.164 (+91…) before hashing.
     * $email may arrive HTML-escaped from the form handlers; it is decoded first.
     */
    function ipu_enhanced_user_data(string $email, string $phone): array {
        $data = [];
        $email = strtolower(trim(html_entity_decode($email, ENT_QUOTES, 'UTF-8')));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Google's normalisation: for gmail.com / googlemail.com, dots in the local part are dropped
            $at = strrpos($email, '@');
            $domain = substr($email, $at + 1);
            if ($domain === 'gmail.com' || $domain === 'googlemail.com') {
                $email = str_replace('.', '', substr($email, 0, $at)) . '@' . $domain;
            }
            $data['sha256_email_address'] = hash('sha256', $email);
        }
        $e164 = ipu_e164_phone($phone);
        if ($e164 !== '') {
            $data['sha256_phone_number'] = hash('sha256', $e164);
        }
        return $data;
    }
}
