<?php
/**
 * Contact form handler. Accepts POST only.
 * JavaScript requests (Accept: application/json) get JSON back;
 * plain form posts are redirected to the page they came from.
 */
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/contact.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

/** Finish the request with a result. */
function respond(bool $ok, string $code = '', array $fields = []): never
{
    global $wantsJson;
    if ($wantsJson) {
        http_response_code($ok ? 200 : ($code === 'rate' ? 429 : 422));
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok'      => $ok,
            'code'    => $code,
            'message' => $ok ? 'Thank you for getting in touch.' : contact_error_text($code),
            'fields'  => $fields,
            // A fresh token lets the page retry once if the old one went stale.
            'token'   => in_array($code, ['token', 'expired'], true) ? form_token('contact') : null,
        ]);
        exit;
    }
    // Only allow redirects back to a page of this site.
    $return = (string) ($_POST['return'] ?? '/');
    if (!preg_match('~^/[a-z0-9\-/]*$~', $return)) {
        $return = '/';
    }
    $to = base_path() . $return . ($ok ? '?sent=1' : '?error=' . rawurlencode($code)) . '#contact';
    header('Location: ' . $to, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

// 1. Honeypot: real people never fill the hidden field. Pretend it worked.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true);
}

// 2. Signed token: blocks cross-site posts, stale pages and instant bot posts.
$tokenError = form_token_check((string) ($_POST['token'] ?? ''), 'contact');
if ($tokenError !== null) {
    respond(false, $tokenError);
}

// 3. Field validation (the browser checks too, but never trust it).
[$data, $errors] = contact_validate($_POST);
if ($errors) {
    respond(false, (string) array_key_first($errors), $errors);
}

// 4. Content checks.
if (contact_looks_like_spam($data)) {
    respond(true); // silently drop
}

// 5. Rate limit per visitor.
if (contact_rate_limited()) {
    respond(false, 'rate');
}

// 6. Deliver.
respond(contact_deliver($data), 'server');
