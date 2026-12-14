<?php
declare(strict_types=1);

/** Site setting by dotted key, e.g. cfg('contact.min_seconds'). */
function cfg(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['CFG'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape for HTML output. */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Folder the site runs from ('' at the domain root, '/uniloom' in a sub-folder),
 * so the same code works on localhost and on the live host.
 */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(str_replace('\\', '/', dirname($script)), '/.');
    }
    return $base;
}

/** Link to a page by slug: url('about') -> /about, url('') -> / */
function url(string $slug = ''): string
{
    $slug = trim($slug, '/');
    return base_path() . '/' . $slug;
}

/** Absolute URL, for canonical, Open Graph and the sitemap. */
function abs_url(string $path = ''): string
{
    return rtrim((string) cfg('site_url'), '/') . '/' . ltrim($path, '/');
}

/**
 * Versioned asset URL: asset('css/base.css') -> /assets/css/base.css?v=1733930000
 * The version is the file's modified time, so every edit gets a new URL and
 * browsers fetch the new file at once, while unchanged files stay cached.
 */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = ROOT . '/assets/' . $path;
    $v = is_file($file) ? (string) filemtime($file) : '0';
    return base_path() . '/assets/' . $path . '?v=' . $v;
}

/** <link> tags for a list of stylesheets. */
function styles(array $files): string
{
    $out = '';
    foreach ($files as $f) {
        $out .= '<link rel="stylesheet" href="' . e(asset('css/' . $f)) . '">' . "\n";
    }
    return $out;
}

/** Deferred <script> tags for a list of scripts. */
function scripts(array $files): string
{
    $out = '';
    foreach ($files as $f) {
        $out .= '<script src="' . e(asset('js/' . $f)) . '" defer></script>' . "\n";
    }
    return $out;
}

/**
 * Responsive image with WebP and JPEG sources.
 * Files must exist as assets/img/{$name}-{$width}.webp and .jpg
 *
 * @param string $name   path under assets/img without width/extension, e.g. 'home/ba-before'
 * @param int[]  $widths available widths, smallest first
 * @param string $alt    alternative text (empty only for decorative images)
 * @param int    $w,$h   intrinsic size of the largest file, used to reserve space
 * @param array  $opt    sizes, class, lazy (bool), fetchpriority
 */
function picture(string $name, array $widths, string $alt, int $w, int $h, array $opt = []): string
{
    $sizes = $opt['sizes'] ?? '100vw';
    $set = static function (string $ext) use ($name, $widths): string {
        $parts = [];
        foreach ($widths as $wd) {
            $parts[] = asset("img/{$name}-{$wd}.{$ext}") . " {$wd}w";
        }
        return implode(', ', $parts);
    };
    $largest = end($widths);
    $lazy = $opt['lazy'] ?? true;
    $attrs = ' width="' . $w . '" height="' . $h . '"'
        . ' alt="' . e($alt) . '"'
        . ($lazy ? ' loading="lazy"' : '')
        . ' decoding="async"'
        . (isset($opt['fetchpriority']) ? ' fetchpriority="' . e($opt['fetchpriority']) . '"' : '')
        . (isset($opt['class']) ? ' class="' . e($opt['class']) . '"' : '')
        . ' data-zoom-src="' . e(asset("img/{$name}-{$largest}.webp")) . '"';

    return '<picture>'
        . '<source type="image/webp" srcset="' . e($set('webp')) . '" sizes="' . e($sizes) . '">'
        . '<img src="' . e(asset("img/{$name}-{$largest}.jpg")) . '" srcset="' . e($set('jpg')) . '" sizes="' . e($sizes) . '"' . $attrs . '>'
        . '</picture>';
}

/** Is this nav slug the page being shown? */
function is_current(string $slug): bool
{
    return ($GLOBALS['page']['slug'] ?? '') === $slug;
}

/** Inline SVG icon from includes/icons.php */
function icon(string $name): string
{
    static $icons = null;
    if ($icons === null) {
        $icons = require __DIR__ . '/icons.php';
    }
    return $icons[$name] ?? '';
}

/**
 * Numbered figure: photograph with magnifier lens and caption.
 * $img = [name, widths[], alt, width, height, sizes]
 */
function figure(int $no, array $img, string $caption, string $class = '', array $opt = []): string
{
    [$name, $widths, $alt, $w, $h, $sizes] = $img;
    return '<figure class="fig' . ($class !== '' ? ' ' . e($class) : '') . '" data-reveal>'
        . '<div class="frame natural macro" tabindex="0" role="group" aria-label="Figure ' . $no . '. Magnifier: hover, or focus and use the arrow keys.">'
        . picture($name, $widths, $alt, $w, $h, ['sizes' => $sizes] + $opt)
        . '</div>'
        . ($caption !== '' ? '<figcaption><span class="fig-no">Fig. ' . $no . '</span> ' . e($caption) . '</figcaption>' : '')
        . '</figure>';
}
