<?php
/**
 * Normalise a user-typed Indian mobile number to its bare 10-digit form.
 *
 * Accepts "+91 98999 91342", "+91-9899991342", "919899991342",
 * "09899991342", "98999 91342" etc. Returns the 10-digit mobile
 * (matching ^[6-9]\d{9}$) or null when it cannot be one or is an obvious fake.
 * Mirrors window.ipuNormalizePhone in assets/js/app.js, except the fakes: those are refused here only.
 */
if (!function_exists('ipu_normalize_phone')) {
    function ipu_normalize_phone(string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($digits) === 12 && strncmp($digits, '91', 2) === 0) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && $digits[0] === '0') {
            $digits = substr($digits, 1);
        }
        // Obvious fakes: one digit repeated ten times, or the keypad run 9876543210.
        if (preg_match('/^(\d)\1{9}$/', $digits) || $digits === '9876543210') { return null; }
        return preg_match('/^[6-9]\d{9}$/', $digits) ? $digits : null;
    }
}
