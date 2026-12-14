<?php
/**
 * Email notification for each contact message.
 * Uses SMTP when contact.email.smtp.host is set (recommended), otherwise the
 * host's mail(). Visitor input never goes into headers, except a validated
 * Reply-To address.
 */
declare(strict_types=1);

/** @return bool|null true sent, false failed, null switched off */
function email_send(array $entry): ?bool
{
    $conf = (array) cfg('contact.email', []);
    if (empty($conf['enabled']) || empty($conf['to']) || empty($conf['from'])) {
        return null;
    }
    $lines = [
        'Name: ' . $entry['name'],
        'Organisation: ' . $entry['organisation'],
        'Enquiry Type: ' . $entry['enquiry_type'],
        'Email: ' . $entry['email'],
        'Received: ' . $entry['received_at'],
        '',
        $entry['message'],
    ];
    $subject = 'New enquiry from the UNILOOM website';
    $headers = [
        'From'                      => 'UNILOOM website <' . $conf['from'] . '>',
        'Reply-To'                  => $entry['email'],
        'MIME-Version'              => '1.0',
        'Content-Type'              => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    $body = chunk_split(base64_encode(implode("\r\n", $lines)));

    if (empty($conf['smtp']['host'])) {
        return mail((string) $conf['to'], $subject, $body, $headers);
    }
    try {
        smtp_send($conf['smtp'], (string) $conf['from'], (string) $conf['to'], $subject, $headers, $body);
        return true;
    } catch (RuntimeException $e) {
        error_log('[contact] email: ' . $e->getMessage());
        return false;
    }
}

/**
 * Minimal SMTP client. $smtp: host, port, secure ('ssl', 'tls' or ''), user, pass.
 * @throws RuntimeException
 */
function smtp_send(array $smtp, string $from, string $to, string $subject, array $headers, string $body): void
{
    $secure = (string) ($smtp['secure'] ?? 'ssl');
    $target = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $smtp['host'] . ':' . (int) ($smtp['port'] ?? 465);
    $fp = @stream_socket_client($target, $errno, $error, 6);
    if ($fp === false) {
        throw new RuntimeException("cannot connect: $error");
    }
    stream_set_timeout($fp, 6);

    $talk = static function (?string $line, int $expect) use ($fp): void {
        if ($line !== null) {
            fwrite($fp, $line . "\r\n");
        }
        do {
            $reply = fgets($fp, 1024);
        } while (is_string($reply) && ($reply[3] ?? '') === '-');
        if (!is_string($reply) || (int) substr($reply, 0, 3) !== $expect) {
            throw new RuntimeException('expected ' . $expect . ', got ' . trim((string) $reply));
        }
    };

    try {
        $hello = 'EHLO ' . (parse_url((string) cfg('site_url'), PHP_URL_HOST) ?: 'localhost');
        $talk(null, 220);
        $talk($hello, 250);
        if ($secure === 'tls') {
            $talk('STARTTLS', 220);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('TLS failed');
            }
            $talk($hello, 250);
        }
        if (!empty($smtp['user'])) {
            $talk('AUTH LOGIN', 334);
            $talk(base64_encode((string) $smtp['user']), 334);
            $talk(base64_encode((string) $smtp['pass']), 235);
        }
        $talk("MAIL FROM:<$from>", 250);
        foreach (array_map('trim', explode(',', $to)) as $rcpt) {
            $talk("RCPT TO:<$rcpt>", 250);
        }
        $talk('DATA', 354);
        $message = 'Date: ' . date('r') . "\r\nTo: $to\r\nSubject: $subject\r\n";
        foreach ($headers as $name => $value) {
            $message .= "$name: $value\r\n";
        }
        $talk($message . "\r\n" . $body . '.', 250);
        fwrite($fp, "QUIT\r\n");
    } finally {
        fclose($fp);
    }
}
