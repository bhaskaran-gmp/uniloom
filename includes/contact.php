<?php
/**
 * Contact form logic: validation, spam checks, rate limit and delivery.
 * Delivery: database, Google Sheets and email (see includes/integrations/),
 * each switched on in config. A copy is also kept in storage/submissions/.
 */
declare(strict_types=1);

require_once __DIR__ . '/integrations/google-sheets.php';
require_once __DIR__ . '/integrations/email.php';
require_once __DIR__ . '/integrations/database.php';

function contact_error_text(string $code): string
{
    return match ($code) {
        'name'      => 'Please enter your name.',
        'email'     => 'Please enter a valid email address.',
        'message'   => 'Please enter a message.',
        'too_fast', 'token', 'expired', 'spam' => 'Please wait a moment and try again.',
        'rate'      => 'Please wait a little before sending another message.',
        default     => 'Sorry, your message could not be sent. Please try again in a moment.',
    };
}

/** Trim, strip control characters and cap the length of one field. */
function contact_clean(mixed $value, int $max, bool $multiline = false): string
{
    $value = is_string($value) ? $value : '';
    $value = str_replace("\r\n", "\n", $value);
    $value = $multiline
        ? preg_replace('/[^\P{C}\n\t]/u', '', $value)
        : preg_replace('/\p{C}/u', '', $value);
    $value = trim((string) $value);
    return mb_substr($value, 0, $max, 'UTF-8');
}

/**
 * @return array{0: array<string,string>, 1: array<string,string>} [data, errors]
 */
function contact_validate(array $in): array
{
    $data = [
        'name'         => contact_clean($in['name'] ?? '', 120),
        'organisation' => contact_clean($in['organisation'] ?? '', 160),
        // Only the listed choices are accepted; the home page form has no such field.
        'enquiry_type' => in_array($in['enquiry_type'] ?? '', (array) cfg('contact.enquiry_types', []), true)
            ? $in['enquiry_type'] : '',
        'email'        => contact_clean($in['email'] ?? '', 200),
        'message'      => contact_clean($in['message'] ?? '', 5000, true),
    ];
    $errors = [];
    if ($data['name'] === '') {
        $errors['name'] = contact_error_text('name');
    }
    if ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = contact_error_text('email');
    }
    if ($data['message'] === '') {
        $errors['message'] = contact_error_text('message');
    }
    return [$data, $errors];
}

/** Very simple content checks that catch most automated spam. */
function contact_looks_like_spam(array $data): bool
{
    $links = preg_match_all('~https?://|www\.~i', $data['message']);
    if ($links > 3) {
        return true;
    }
    // Links or markup in the name field are never genuine.
    return (bool) preg_match('~https?://|www\.|<[a-z]|\[url~i', $data['name'] . ' ' . $data['organisation']);
}

/** Client IP, stored only as a salted hash. */
function contact_ip_hash(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return hash_hmac('sha256', $ip, form_secret());
}

/** True when this visitor has sent too many messages recently. Records the attempt otherwise. */
function contact_rate_limited(): bool
{
    $dir = ROOT . '/storage/ratelimit';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $file   = $dir . '/' . substr(contact_ip_hash(), 0, 32) . '.json';
    $window = (int) cfg('contact.rate_limit_window', 600);
    $max    = (int) cfg('contact.rate_limit_max', 5);
    $now    = time();

    $fh = fopen($file, 'c+');
    if ($fh === false) {
        return false; // never block a real visitor because of a file problem
    }
    flock($fh, LOCK_EX);
    $hits = json_decode((string) stream_get_contents($fh), true);
    $hits = array_values(array_filter(is_array($hits) ? $hits : [], static fn ($t) => is_int($t) && $t > $now - $window));
    $limited = count($hits) >= $max;
    if (!$limited) {
        $hits[] = $now;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($hits));
    }
    flock($fh, LOCK_UN);
    fclose($fh);

    // Occasionally clear out old files.
    if (random_int(1, 50) === 1) {
        foreach (glob($dir . '/*.json') ?: [] as $old) {
            if (filemtime($old) < $now - $window) {
                @unlink($old);
            }
        }
    }
    return $limited;
}

/** Local backup: one JSON line per message, in a folder the web cannot reach. */
function contact_store_local(array $entry): bool
{
    $dir = ROOT . '/storage/submissions';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    return file_put_contents($dir . '/' . date('Y-m') . '.jsonl', $line, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Send a validated message everywhere it should go.
 * Returns true when at least one destination accepted it.
 */
function contact_deliver(array $data): bool
{
    $entry = $data + [
        'received_at' => date('c'),
        'page'        => contact_clean($_POST['return'] ?? '', 120),
        'user_agent'  => contact_clean($_SERVER['HTTP_USER_AGENT'] ?? '', 300),
    ];

    $ok = false;
    if (cfg('contact.local_backup', true)) {
        $ok = contact_store_local($entry) || $ok;
    }
    // Each integration returns true (sent), false (failed) or null (switched off).
    // Database first, so the backup exists even if a later service is slow.
    foreach (['database_save', 'sheets_send', 'email_send'] as $fn) {
        $result = $fn($entry);
        if ($result === true) {
            $ok = true;
        } elseif ($result === false) {
            error_log('[contact] ' . $fn . ' failed');
        }
    }
    return $ok;
}
