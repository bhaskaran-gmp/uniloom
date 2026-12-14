<?php
/**
 * Appends each contact message to a Google Sheet through a Google Apps Script
 * web app (script and setup steps: google-apps-script.gs in this folder).
 * Settings: contact.google_sheets.
 */
declare(strict_types=1);

/** @return bool|null true sent, false failed, null switched off */
function sheets_send(array $entry): ?bool
{
    $conf = (array) cfg('contact.google_sheets', []);
    if (empty($conf['enabled']) || empty($conf['webhook_url'])) {
        return null;
    }
    $ch = curl_init((string) $conf['webhook_url']);
    curl_setopt_array($ch, [
        CURLOPT_POSTFIELDS     => json_encode($entry + ['secret' => (string) ($conf['secret'] ?? '')]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,   // Apps Script answers through a redirect
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT        => 6,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $reply = is_string($body) ? json_decode($body, true) : null;
    $ok = $status === 200 && is_array($reply) && ($reply['ok'] ?? false) === true;
    if (!$ok) {
        error_log('[contact] sheets: HTTP ' . $status . ' ' . curl_error($ch));
    }
    return $ok;
}
