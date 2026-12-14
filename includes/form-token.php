<?php
/**
 * Signed form tokens (CSRF protection) without PHP sessions, so pages stay
 * cookie-free and cache-friendly.
 *
 * A token is "<issued-time>.<signature>". The signature is an HMAC of the time
 * with a secret kept in storage/. The handler checks the signature, that the
 * token is not too old, and that the form was not filled faster than a human can.
 */
declare(strict_types=1);

function form_secret(): string
{
    $file = ROOT . '/storage/secret.key';
    if (!is_file($file)) {
        if (!is_dir(dirname($file))) {
            mkdir(dirname($file), 0750, true);
        }
        file_put_contents($file, bin2hex(random_bytes(32)), LOCK_EX);
        @chmod($file, 0640);
    }
    return trim((string) file_get_contents($file));
}

function form_token(string $form = 'contact'): string
{
    $t = (string) time();
    return $t . '.' . hash_hmac('sha256', $form . '|' . $t, form_secret());
}

/**
 * @return string|null null when valid, otherwise an error code
 */
function form_token_check(string $token, string $form = 'contact'): ?string
{
    if (!preg_match('/^(\d{9,12})\.([a-f0-9]{64})$/', $token, $m)) {
        return 'token';
    }
    $expected = hash_hmac('sha256', $form . '|' . $m[1], form_secret());
    if (!hash_equals($expected, $m[2])) {
        return 'token';
    }
    $age = time() - (int) $m[1];
    if ($age > (int) cfg('contact.token_lifetime', 7200)) {
        return 'expired';
    }
    if ($age < (int) cfg('contact.min_seconds', 3)) {
        return 'too_fast';
    }
    return null;
}
