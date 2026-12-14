<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'        => 'loom',
    'title'       => 'The Loom | UNILOOM',
    'description' => 'A traditional Himalayan handloom, reimagined for indoor weaving without compromising centuries-old craftsmanship.',
    'og_image'    => 'loom/finished-1600.jpg',
    'css'         => ['loom.css'],
];

$main = '(min-width: 1100px) 500px, (min-width: 901px) 44vw, calc(100vw - 40px)';
$wide = '(min-width: 1100px) 640px, (min-width: 761px) 62vw, calc(100vw - 40px)';
$tall = '(min-width: 1100px) 275px, (min-width: 761px) 28vw, calc(100vw - 40px)';

// Traditional Loom | UNILOOM
$changes = [
    ['Anchored to boulders and stakes', 'Self-supporting'],
    ['Weather-dependent weaving', 'Year-round indoor weaving'],
    ['Constant pressure on legs and feet', 'No sustained foot pressure required'],
    ['Weaver\'s body bears the tension', 'Loom supports the tension'],
];

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <section class="col wide pg-head" aria-labelledby="lm-h">
  <div data-reveal><h1 id="lm-h">The Loom</h1></div>
 </section>

 <!-- 01 -->
 <section class="col wide lm-intro" aria-labelledby="lm-intro">
  <div class="split split-center">
   <div data-reveal>
    <div class="chap-head"><span class="num">01</span><h2 id="lm-intro">Introducing UNILOOM</h2></div>
    <p class="lead">A traditional Himalayan handloom, reimagined for indoor weaving without compromising centuries-old craftsmanship.</p>
   </div>
   <?= figure(1, ['loom/finished', [800, 1600], 'The wooden UNILOOM frame set up for weaving indoors', 1600, 905, $main], 'UNILOOM — the adapted Changpa backstrap loom.', '', ['lazy' => false]) ?>
  </div>
 </section>

 <!-- 02 -->
 <section class="band" aria-labelledby="lm-changed">
  <div class="col wide">
   <div>
    <div class="chap-head" data-reveal><span class="num">02</span><h2 id="lm-changed">What Has Changed?</h2></div>
    <table class="compare" aria-labelledby="lm-changed">
     <thead><tr><th scope="col">Traditional Loom</th><th scope="col">UNILOOM</th></tr></thead>
     <tbody>
<?php foreach ($changes as [$old, $new]): ?>
      <tr data-reveal><td><?= e($old) ?></td><td><?= e($new) ?></td></tr>
<?php endforeach; ?>
     </tbody>
    </table>
    <div class="pair">
     <?= figure(2, ['loom/traditional', [800, 1600], 'A weaver working on the traditional backstrap loom', 1600, 913, $wide], 'Traditional Changpa weaving using outdoor anchors.') ?>
     <?= figure(3, ['loom/adapted', [480, 960], "A weaver's hands working the threads on UNILOOM", 960, 1279, $tall], 'Traditional Changpa weaving with UNILOOM.') ?>
    </div>
    <div class="same" data-reveal>
     <h3>What hasn't changed?</h3>
     <p>The traditional tools, weaving movements, craftsmanship and cultural identity of Changpa weaving. Without the strain of the back and without the need of boulders and makeshift stakes.</p>
    </div>
   </div>
  </div>
 </section>

 <!-- 03 -->
 <section class="col wide" aria-labelledby="lm-words">
  <div class="testimony">
   <div data-reveal>
    <div class="chap-head"><span class="num">03</span><h2 id="lm-words">In the Weaver's Own Words</h2></div>
    <p>UNILOOM in operation, with firsthand feedback from a weaver.</p>
    <p class="mono"><time datetime="PT1M19S">1:19</time></p>
   </div>
   <!-- preload="none": the film downloads only when someone presses play -->
   <video controls preload="none" playsinline width="720" height="1280" poster="<?= e(asset('img/loom/testimony-poster.webp')) ?>" src="<?= e(asset('video/weaver-testimony.mp4')) ?>" aria-labelledby="lm-words"></video>
  </div>
 </section>

 <section class="col wide lm-next" aria-label="Next">
  <div><a class="more" href="<?= e(url('education-and-advocacy')) ?>">Education &amp; Advocacy</a></div>
 </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
