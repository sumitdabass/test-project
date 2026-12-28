<?php
/**
 * sendemail.php — Form submission handler
 * 6-layer duplicate prevention (no CAPTCHA friction):
 *   1. Honeypot           — bots fill hidden `website` field
 *   2. Time-based check   — reject submissions faster than 3 seconds
 *   3. 5-min cooldown     — block any resubmission within 5 minutes (session)
 *   4. Phone session dedup — reject same phone number within the session
 *   5. Cookie 24h dedup   — reject same phone hash within 24 hours (cookie)
 *   6. Persistent phone dedup — reject same phone hash within 7 days (server-side file)
 */
require_once __DIR__ . '/include/helpers/phone-dedup.php';
require_once __DIR__ . '/include/helpers/phone.php';
require_once __DIR__ . '/include/helpers/lead-fallback.php';
require_once __DIR__ . '/include/helpers/form-gates.php';
require_once __DIR__ . '/include/helpers/tracking.php';
require_once __DIR__ . '/include/helpers/lead-sheet.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ── Layer 1: Honeypot — bots fill hidden fields ──────────────────────────
    if (!empty($_POST['website'])) {
        header("Location: /thank-you.php");
        exit();
    }

    // Raw POST fields for the gated paths below (scalar-safe).
    $gated_lead = ipu_gated_lead($_POST, $_SERVER);

    // ── Layer 2: Time-based check — reject submissions faster than 3 seconds ─
    // The session value (server clock) wins over the client-posted one; a future
    // or >24h-old client timestamp is ignored. A gated submit is logged to the
    // fallback file AND mailed with a "[CHECK: time-gate]" subject so a false
    // positive is seen the same day (no Sheet row, no conversion flag).
    $form_loaded = ipu_effective_loaded_at(
        (int)($_POST['form_loaded_at'] ?? 0),
        (int)($_SESSION['form_loaded_at'] ?? 0),
        time()
    );
    if ($form_loaded > 0 && (time() - $form_loaded) < 3) {
        lead_fallback_save($gated_lead, 'time_gate');
        ipu_mail_gated_lead($gated_lead, 'time-gate', __DIR__ . '/include/.private', (string)($_SERVER['REMOTE_ADDR'] ?? ''));
        header("Location: /thank-you.php");
        exit();
    }

    // ── Layer 3: 5-minute cooldown — block any resubmission within 5 min ─────
    $last_submit = $_SESSION['last_submit_time'] ?? 0;
    if ($last_submit > 0 && (time() - $last_submit) < 300) {
        // A different number is a friend or a corrected number on the same device: hold it, do not lose it.
        if (!phone_recently_seen(ipu_normalize_phone($gated_lead['phone']) ?? '', 300)) {
            ipu_hold_lead($gated_lead, 'same-device', __DIR__ . '/include/.private');
        }
        header("Location: /thank-you.php");
        exit();
    }

    // ── Layer 3b: per-IP rate limit — max 20 submissions / 10 min, 150 a day ─────────────
    // Mobile carriers share IPs, so a limited submit that carries a phone is
    // saved to the fallback file and mailed as [CHECK] instead of being dropped.
    if (ipu_ip_rate_limited(__DIR__ . '/include/.private', (string)($_SERVER['REMOTE_ADDR'] ?? ''), time())) {
        ipu_hold_lead($gated_lead, 'rate-limit', __DIR__ . '/include/.private');
        header("Location: /thank-you.php");
        exit();
    }

    // Sanitize input
    $name   = htmlspecialchars(ipu_post_text($_POST, 'name', 100), ENT_QUOTES, 'UTF-8');
    $email  = htmlspecialchars(ipu_post_text($_POST, 'email', 150), ENT_QUOTES, 'UTF-8');
    // Normalise +91 / 91 / 0-prefixed and spaced numbers to 10 digits before
    // validation + dedup hashing; if it cannot be normalised the raw value is kept so
    // it fails the 10-digit check below (existing invalid-phone path).
    $phone_raw = ipu_post_text($_POST, 'phone', 40);
    $phone  = htmlspecialchars(ipu_normalize_phone($phone_raw) ?? $phone_raw, ENT_QUOTES, 'UTF-8');
    $course = htmlspecialchars(ipu_post_text($_POST, 'course', 100), ENT_QUOTES, 'UTF-8');

    // Validate required fields + phone format. On failure, send the visitor back
    // to the page they submitted from (not the homepage) with a whitelisted
    // ?form_error= code that the form renders next to its submit button.
    $return_from = ipu_post_text($_POST, 'page_url', 2000);
    if ($return_from === '' && !empty($_SERVER['HTTP_REFERER'])) {
        $ref = parse_url((string)$_SERVER['HTTP_REFERER']);
        if (is_array($ref) && ($ref['host'] ?? '') === ($_SERVER['HTTP_HOST'] ?? '')) {
            $return_from = ($ref['path'] ?? '/') . (isset($ref['query']) ? '?' . $ref['query'] : '');
        }
    }
    if (!$name || !$phone || !$course) {
        header("Location: " . ipu_form_error_redirect($return_from, 'fields'));
        exit();
    }
    if (ipu_normalize_phone($phone) === null) {   // also refuses obvious fakes such as 9999999999
        header("Location: " . ipu_form_error_redirect($return_from, 'phone'));
        exit();
    }
    // Reject email values containing CR/LF (header-injection guard on Reply-To)
    if ($email !== '' && (preg_match('/[\r\n]/', $email) || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
        $email = '';
    }

    // ── Layers 4-6: same phone again (session, 24h cookie or 7-day log) ───────
    // Within 5 minutes it is a double submit and is ignored. Later it is a real repeat
    // enquiry: delivered marked REPEAT, but never counted as a new conversion.
    $phone_hash   = 'ipu_eq_' . hash('sha256', $phone);
    $repeat_state = ipu_repeat_state($phone, (array)($_SESSION['submitted_phones'] ?? []), !empty($_COOKIE[$phone_hash]));
    if ($repeat_state === 'duplicate') {
        header("Location: /thank-you.php");
        exit();
    }
    $is_repeat = $repeat_state === 'repeat';

    // ── Layer 7: site-wide ceiling — a bot using many addresses is held, not delivered ──
    if (ipu_site_flooded(__DIR__ . '/include/.private', time())) {
        ipu_hold_lead($gated_lead, 'site-limit', __DIR__ . '/include/.private');
        header("Location: /thank-you.php");
        exit();
    }

    // Capture UTM & page source
    $posted_page = ipu_post_text($_POST, 'page_url', 2000);
    $page_url = htmlspecialchars(ipu_strip_form_error($posted_page !== '' ? $posted_page : substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 2000)), ENT_QUOTES, 'UTF-8');
    // gclid + utm_* (filled by app.js; falls back to the page_url query). Control chars
    // stripped, <= 200 chars, HTML-escaped. Only non-empty values reach the mail body.
    $tracking = ipu_tracking_fields($_POST, $posted_page);

    // Send email — strip CR/LF from header-bound fields to prevent header injection
    $subject_name   = str_replace(["\r", "\n"], ' ', $name);
    $subject_course = str_replace(["\r", "\n"], ' ', $course);
    $to = "sumitdabass@gmail.com,sonamdabas222@gmail.com";
    $subject = ($is_repeat ? "REPEAT Enquiry" : "New Enquiry") . ": $subject_name - $subject_course";

    $message  = "Name: $name\r\n";
    $message .= "Phone: $phone\r\n";
    $message .= "Email: $email\r\n";
    $message .= "Course: $course\r\n";
    $message .= "Source: $page_url\r\n";
    $message .= ipu_tracking_mail_lines($tracking);
    $message .= "Time: " . date('Y-m-d H:i:s') . "\r\n";

    $headers  = "From: noreply@ipu.co.in\r\n";
    $headers .= "Reply-To: " . ($email ?: 'admission@ipu.co.in') . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    $headers .= "X-Priority: 1\r\n";

    $mail_ok = mail($to, $subject, $message, $headers);

    // Send to the owner's Google Sheet (URL + key: include/.private/lead-sheet.json)
    $sheet_ok = ipu_send_lead_to_sheet(ipu_sheet_safe_row([
        'name'   => ($is_repeat ? '[REPEAT] ' : '') . $name,
        'email'  => $email,
        'phone'  => $phone,
        'course' => $course,
        'page'   => $page_url,
    ] + $tracking));   // formula-injection guard: Sheet only, the mail keeps the raw values

    // If EITHER delivery channel failed, persist the full lead so it is recoverable.
    if (!$mail_ok || !$sheet_ok) {
        lead_fallback_save([
            'name' => $name, 'phone' => $phone, 'email' => $email,
            'course' => $course, 'source' => $page_url,
        ] + $tracking + [
            'mail_ok' => (bool)$mail_ok, 'sheet_ok' => $sheet_ok,
        ], 'delivery_failure');
    }

    if ($is_repeat) {   // delivered, but not a new lead: no conversion flag, no lead count
        $_SESSION['last_submit_time'] = time();
        phone_record_seen($phone);
        header("Location: /thank-you.php");
        exit();
    }

    // Store for enhanced conversions
    $_SESSION['enh_email'] = $email;
    $_SESSION['enh_phone'] = $phone;

    // Record dedup state so subsequent submissions are blocked
    $_SESSION['last_submit_time']   = time();
    $_SESSION['submitted_phones'][] = $phone;
    setcookie($phone_hash, '1', time() + 86400, '/', '', true, true);
    phone_record_seen($phone);
    lead_record($phone, 'sendemail');

    // Redirect to thank-you with success flag (only genuine submissions get src=submit)
    // One-shot flag: thank-you.php fires form_submission only when this is set (then unsets it)
    $_SESSION['lead_ok'] = 1;
    header("Location: /thank-you.php?src=submit");
    exit();

} else {
    header("Location: /");
    exit();
}
?>
