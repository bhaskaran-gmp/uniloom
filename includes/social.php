<?php
declare(strict_types=1);

$names = ['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube'];
$links = array_filter((array) cfg('social'));
// The footer shows all four icons, as designed, even before the addresses are known.
if (!empty($socialAll)) {
    $links = array_merge(array_fill_keys(array_keys($names), '#top'), $links);
}
if ($links): ?>
<ul class="social" aria-label="Social media">
<?php foreach ($links as $key => $href): ?>
 <li><a href="<?= e($href) ?>"<?= $href === '#top' ? '' : ' rel="noopener" target="_blank"' ?> aria-label="<?= e(cfg('site_name') . ' on ' . ($names[$key] ?? $key) . ($href === '#top' ? '' : ' (opens in a new tab)')) ?>"><?= icon($key) ?></a></li>
<?php endforeach; ?>
</ul>
<?php endif;
