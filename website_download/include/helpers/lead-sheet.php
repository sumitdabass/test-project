<?php
/**
 * lead-sheet.php — sends one lead to the owner's Google Sheet (Apps Script web app).
 * The URL and private key live only on the server, in include/.private/lead-sheet.json
 * ({"url": "...", "key": "..."}). This repo is public: never commit them.
 * Never throws. Returns true only when the script confirms the row was written
 * (Apps Script answers HTTP 200 even on errors, so the body is checked).
 */
if (!function_exists('ipu_send_lead_to_sheet')) {
    function ipu_send_lead_to_sheet(array $row, ?string $config_file = null): bool {
        $config_file = $config_file ?? __DIR__ . '/../.private/lead-sheet.json';
        $cfg = json_decode((string)@file_get_contents($config_file), true);
        if (!is_array($cfg) || empty($cfg['url']) || empty($cfg['key'])) {
            @error_log('lead-sheet: missing or invalid config');
            return false;
        }
        $body = json_encode(['key' => $cfg['key']] + $row, JSON_INVALID_UTF8_SUBSTITUTE);
        $ch = curl_init($cfg['url']);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $resp = json_decode((string)curl_exec($ch), true);
        $ok = is_array($resp) && ($resp['ok'] ?? false) === true;
        if (!$ok) {
            @error_log('lead-sheet: not saved, http ' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . ', curl ' . curl_errno($ch));
        }
        curl_close($ch);
        return $ok;
    }
}
