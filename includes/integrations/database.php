<?php
/**
 * Backs up each contact message in MySQL / MariaDB.
 * Table: see includes/integrations/schema.sql. Settings: contact.database.
 */
declare(strict_types=1);

/** @return bool|null true saved, false failed, null switched off */
function database_save(array $entry): ?bool
{
    $conf = (array) cfg('contact.database', []);
    if (empty($conf['enabled']) || empty($conf['dsn'])) {
        return null;
    }
    try {
        $db = new PDO((string) $conf['dsn'], (string) $conf['user'], (string) $conf['pass'], [
            PDO::ATTR_ERRMODE          => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT          => 5,
        ]);
        $stmt = $db->prepare(
            'INSERT INTO contact_messages (received_at, name, organisation, enquiry_type, email, message, page, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            date('Y-m-d H:i:s', strtotime($entry['received_at'])),
            $entry['name'], $entry['organisation'], $entry['enquiry_type'], $entry['email'],
            $entry['message'], $entry['page'], $entry['user_agent'],
        ]);
    } catch (PDOException $e) {
        error_log('[contact] database: ' . $e->getMessage());
        return false;
    }
}
