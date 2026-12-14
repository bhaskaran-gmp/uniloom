# UNILOOM website - hosting notes (approval copy)

## Requirements
Apache with mod_rewrite and PHP 8.1 or newer (extensions: curl, mbstring, openssl, pdo_mysql).

## Install
1. Unzip into the web root (public_html), keeping the folder structure. Include the hidden .htaccess files.
2. Make sure PHP can write to storage/.
3. Open the site. Pages have clean addresses, e.g. /about.
   If you install in a sub-folder (e.g. /preview/), edit .htaccess:
   RewriteBase /preview/   and   ErrorDocument 404 /preview/404.php

## Approval copy - change before going public
- .htaccess sends "noindex" so search engines ignore this copy. Delete that block at launch.
- After SSL is active, uncomment the "Force HTTPS" lines in .htaccess.
- In includes/config.php set 'live' => true for each finished page (used by the sitemap).

## Known gaps
- The Awards & Recognition page is not built yet (its links show "page not found").
- Some text is Lorem ipsum or a placeholder, awaiting the client.
- The footer Subscribe box is inactive.

## Contact form
Works without setup: messages are saved in storage/submissions/ (not web-accessible).
No email is sent until configured. To switch on, create includes/config.local.php:

    <?php
    return ['contact' => [
        'email' => ['enabled' => true, 'to' => '...', 'from' => '...',
                    'smtp' => ['host' => '...', 'port' => 465, 'secure' => 'ssl', 'user' => '...', 'pass' => '...']],
        'database' => ['enabled' => true, 'dsn' => 'mysql:host=localhost;dbname=...;charset=utf8mb4',
                       'user' => '...', 'pass' => '...'],
        'google_sheets' => ['enabled' => true, 'webhook_url' => '...', 'secret' => '...'],
    ]];

Database table: includes/integrations/schema.sql
Google Sheet script and steps: includes/integrations/google-apps-script.gs
