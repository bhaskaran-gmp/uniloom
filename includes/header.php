<?php declare(strict_types=1); ?>
<header class="rail">
 <a class="wordmark" href="<?= e(url()) ?>" aria-label="<?= e(cfg('site_name')) ?>, home"><span aria-hidden="true">Unil<span class="oo">o</span><span class="oo2">o</span>m</span></a>
 <button class="menu-btn" type="button" aria-expanded="false" aria-controls="site-nav">Index</button>
 <nav id="site-nav" aria-label="Main">
  <ol>
<?php foreach (cfg('nav') as $item): ?>
   <li><a href="<?= e(url($item['slug'])) ?>"<?= is_current($item['slug']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
  </ol>
 </nav>
 <div class="foot">
  <p class="mono foot-label">Text size</p>
  <div class="sizer" role="group" aria-label="Text size">
   <button type="button" data-size="-0.1" aria-label="Smaller text">A&minus;</button>
   <button type="button" data-size="0" aria-label="Reset text size"><span data-size-out>100%</span></button>
   <button type="button" data-size="0.1" aria-label="Larger text">A+</button>
  </div>
  <?php require __DIR__ . '/social.php'; ?>
 </div>
</header>
