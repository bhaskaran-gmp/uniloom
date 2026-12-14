<?php
/**
 * Loaded first by every page: settings, helpers and HTTP headers.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

$GLOBALS['CFG'] = require __DIR__ . '/config.php';

// Settings that differ per server (passwords, webhook URL) override the above.
if (is_file(__DIR__ . '/config.local.php')) {
    $GLOBALS['CFG'] = array_replace_recursive($GLOBALS['CFG'], require __DIR__ . '/config.local.php');
}

require __DIR__ . '/helpers.php';
require __DIR__ . '/form-token.php';

// HTML always revalidates, so an edited page shows on the next load.
// Versioned assets (see asset()) are cached for a year by .htaccess.
if (!headers_sent() && PHP_SAPI !== 'cli') {
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate, max-age=0');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
}
