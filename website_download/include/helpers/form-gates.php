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
