<?php
/**
 * Site-wide settings. Edit values here, never in the page files.
 * Compatible with PHP 8.1+.
 */
declare(strict_types=1);

return [
    // Public address of the live site, without a trailing slash.
    // Used for canonical links, Open Graph and the sitemap.
    'site_url'  => 'https://uniloom.in',
    'site_name' => 'UNILOOM',
    'lang'      => 'en',
    'locale'    => 'en_IN',
    'theme_color' => '#235579',

    // Main navigation, in order. 'slug' is the page file name without .php.
    // 'live' => false keeps a page out of the sitemap until it is approved.
    'nav' => [
        ['label' => 'About Me',               'slug' => 'about',                  'live' => false],
        ['label' => 'The Story',              'slug' => 'story',                  'live' => false],
        ['label' => 'The Research',           'slug' => 'research',               'live' => false],
        ['label' => 'The Loom',               'slug' => 'loom',                   'live' => false],
        ['label' => 'Education & Advocacy',   'slug' => 'education-and-advocacy', 'live' => false],
        ['label' => 'Awards & Recognition',   'slug' => 'awards',                 'live' => false],
        ['label' => 'Contact',                'slug' => 'contact',                'live' => false],
    ],

    // Social profiles. Leave a URL empty to hide that icon.
    'social' => [
        'linkedin'  => '',
        'instagram' => '',
        'facebook'  => '',
        'youtube'   => '',
    ],

    // Contact form. Real passwords, URLs and addresses go in config.local.php
    // (same shape as this file, only the keys you change), not here.
    'contact' => [
        'public_email'    => '',     // shown on the Contact page once supplied
        'enquiry_types'   => ['Weaver or Studio Enquiry', 'Collaboration', 'Research', 'Media', 'General'],
        'min_seconds'     => 3,      // a form sent faster than this is treated as a bot
        'token_lifetime'  => 7200,   // seconds a form token stays valid
        'rate_limit_max'  => 5,      // submissions allowed per IP ...
        'rate_limit_window' => 600,  // ... within this many seconds
        'local_backup'    => true,   // keep a copy in storage/submissions (protected folder)

        'google_sheets' => ['enabled' => false, 'webhook_url' => '', 'secret' => ''],
        'email'         => ['enabled' => false, 'to' => '', 'from' => '',
                            'smtp' => ['host' => '', 'port' => 465, 'secure' => 'ssl', 'user' => '', 'pass' => '']],
        'database'      => ['enabled' => false, 'dsn' => '', 'user' => '', 'pass' => ''],
    ],
];
