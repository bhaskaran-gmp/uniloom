<?php
/**
 * Document head and site header. Expects $page from the calling page:
 *   slug, title, description, og_image (path under assets/img), css[], js[], preload[]
 */
declare(strict_types=1);

$page = $GLOBALS['page'] = $page ?? [];
$siteName  = (string) cfg('site_name');
$title     = $page['title'] ?? $siteName;
$desc      = $page['description'] ?? '';
$canonical = abs_url($page['slug'] ?? '');
$ogImage   = isset($page['og_image']) ? abs_url('assets/img/' . $page['og_image']) : '';

// Shared stylesheets first, then the page's own.
$css = array_merge(['base.css', 'layout.css', 'components.css'], $page['css'] ?? []);
?>
<!DOCTYPE html>
<html lang="<?= e(cfg('lang')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($desc !== ''): ?>
<meta name="description" content="<?= e($desc) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="<?= e(cfg('theme_color')) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:locale" content="<?= e(cfg('locale')) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc !== ''): ?>
<meta property="og:description" content="<?= e($desc) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($ogImage !== ''): ?>
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>

<link rel="preload" href="<?= e(asset('fonts/source-serif-4-var.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(asset('fonts/montserrat-var.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<?php foreach ($page['preload'] ?? [] as $p): ?>
<link rel="preload" href="<?= e($p['href']) ?>" as="<?= e($p['as']) ?>"<?= isset($p['type']) ? ' type="' . e($p['type']) . '"' : '' ?><?= isset($p['media']) ? ' media="' . e($p['media']) . '"' : '' ?><?= isset($p['imagesrcset']) ? ' imagesrcset="' . e($p['imagesrcset']) . '" imagesizes="' . e($p['imagesizes'] ?? '100vw') . '"' : '' ?> fetchpriority="high">
<?php endforeach; ?>
<?= styles($css) ?>
<?= scripts(array_merge(['site.js'], $page['js'] ?? [])) ?>
</head>
<body id="top">
<a class="skip" href="#main">Skip to content</a>
<?php require __DIR__ . '/header.php'; ?>
<div class="page">
