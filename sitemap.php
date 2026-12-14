<?php
/**
 * sitemap.xml (served at /sitemap.xml by .htaccess).
 * Lists the home page and every nav page marked 'live' => true in config.php.
 */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$pages = [['slug' => '', 'file' => 'index.php']];
foreach (cfg('nav') as $item) {
    if (!empty($item['live']) && is_file(__DIR__ . '/' . $item['slug'] . '.php')) {
        $pages[] = ['slug' => $item['slug'], 'file' => $item['slug'] . '.php'];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($pages as $p) {
    echo '  <url><loc>', e(abs_url($p['slug'])), '</loc><lastmod>',
        date('Y-m-d', (int) filemtime(__DIR__ . '/' . $p['file'])), '</lastmod></url>', "\n";
}
echo '</urlset>', "\n";
