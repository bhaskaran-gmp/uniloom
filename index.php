<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'slug'        => '',
    'title'       => 'UNILOOM | Same Tradition. Better Working Conditions.',
    'description' => 'UNILOOM reimagines the traditional Changpa backstrap loom, not the craft itself, so weavers in Ladakh can work indoors while preserving generations of traditional knowledge and technique.',
    'og_image'    => 'home/hero-poster-1600.jpg',
    'css'         => ['home.css'],
    'js'          => ['home.js', 'weave-compare.js', 'contact-form.js'],
    'preload'     => [
        ['href' => asset('img/home/hero-poster-1600.webp'), 'as' => 'image', 'type' => 'image/webp'],
    ],
];

$awards = [
    ['img' => 'logos/iris.png',              'w' => 181, 'h' => 240, 'alt' => 'IRIS National Fair',          'caption' => 'IRIS National Finalist'],
    ['img' => 'logos/crest.svg',             'w' => 250, 'h' => 197, 'alt' => 'CREST Awards',                'caption' => 'Gold CREST Award'],
    ['img' => 'logos/unesco-silk-roads.png', 'w' => 320, 'h' => 243, 'alt' => 'UNESCO Silk Roads Programme', 'caption' => '1st Place Honourable Mention (portrait photography)'],
    ['img' => 'logos/thub.png',              'w' => 300, 'h' => 249, 'alt' => 'T-Hub',                       'caption' => 'Social Impact Award'],
];

$rowSizes  = '(min-width: 1000px) 600px, (min-width: 760px) calc(100vw - 144px), calc(100vw - 40px)';

// Photo and text rows: [figure no, image, widths, width, height, alt, heading, text]
$rows = [
    [2, 'weaving-weather', [720, 1086], 1086, 724,
        'An elderly Changpa woman in red traditional clothing weaving on a wooden backstrap loom with white warp threads',
        'Weaving & the Weather',
        'In Ladakh, the changing seasons affect how people earn. For Changpa weavers whose traditional loom is set up outdoors, harsh winters can put a pause to months of productive work. By making indoor weaving possible, UNILOOM opens up opportunities for year-round production, more consistent earnings and greater financial independence.'],
    [3, 'source-of-income', [720, 1086], 1086, 724,
        'Folded traditional handwoven fabrics in white, brown and grey laid out on a cloth on the grass',
        'A Source of Income',
        'Weaving is an important source of income for Changpa women and their families. By enabling indoor weaving throughout the year, UNILOOM aims to increase earning opportunities while preserving traditional weaving techniques.'],
    [4, 'physics-culture', [900, 1800], 1800, 929,
        'Force measurements being taken on a traditional backstrap loom with a digital force gauge during experimental testing',
        'Physics + Culture',
        'UNILOOM began with an interest in understanding how the Changpa people live and work. Photography helped document their everyday lives, ethnography helped identify the problem, and physics provided a way to address it.'],
];

// Little details: each entry is copied word for word from another page of the site.
$details = [
    'Project'     => ['A traditional Himalayan handloom, reimagined for indoor weaving without compromising centuries-old craftsmanship.'],                                   // The Loom
    'Recognition' => [
        'At 16, I was the youngest finalist in the Accessibility, Disability Inclusion & Education category of the Social Impact Award India 2026.',                        // Research
        'Following a nationwide selection process, UNILOOM and its associated research were showcased at the IRIS National Fair in Ahmedabad, from 22–24 November 2026.',     // Research
    ],
    'Purpose'     => ['The less the women could weave during the colder months, the less their families could earn, making it increasingly difficult to sustain their traditional way of life.'], // The Story
    'Design'      => ['Through mentorship at Impact Hub Hyderabad, UNILOOM expanded its design objectives to encompass affordability, portability, inclusivity and adaptability.'], // Research
    'Focus areas' => ['Engineering Mechanics. Indigenous Knowledge. Human-Centred Design.'],                                                                                 // Research
];

require __DIR__ . '/includes/head.php';
?>
<main id="main">
 <h1 class="sr">UNILOOM</h1>

 <div class="film-wrap">
  <section class="film" id="film" aria-label="Opening film">
   <video id="hero-video" autoplay muted loop playsinline preload="metadata" disablepictureinpicture
          poster="<?= e(asset('img/home/hero-poster-1600.webp')) ?>" width="1920" height="1080"
          aria-label="Aerial view of a grassland valley with yaks, tents and mountains">
    <source src="<?= e(asset('video/hero-720.mp4')) ?>" type="video/mp4" media="(max-width: 900px)">
    <source src="<?= e(asset('video/hero-1080.mp4')) ?>" type="video/mp4">
   </video>
   <button class="ctrl" type="button" data-pause="#film" data-play="Play film" data-stop="Pause film" aria-pressed="false"><?= icon('pause') . icon('play') ?><span class="lab">Pause film</span></button>
  </section>
 </div>

 <!-- DUMMY headline until the client supplies one -->
 <div class="col wide hero-line">
  <p data-reveal><?php foreach (explode(' ', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.') as $i => $word): ?><span class="w"><span style="transition-delay:<?= $i * 90 ?>ms"><?= e($word) ?></span></span> <?php endforeach; ?></p>
 </div>

 <section class="loomrows slim" aria-labelledby="ap">
  <div class="col wide">
   <div class="slim-row">
    <svg id="weave" viewBox="0 0 800 260" preserveAspectRatio="none" aria-hidden="true" focusable="false"></svg>
    <div class="partner" data-reveal>
     <h2 id="ap">Adoption Partner</h2>
     <img src="<?= e(asset('img/logos/ame-studio.png')) ?>" width="208" height="96" alt="AME Studio" loading="lazy" decoding="async">
    </div>
   </div>
  </div>
 </section>

 <!-- Before and after: the new loom is woven over the old one as you scroll -->
 <section class="col wide" aria-labelledby="c1">
  <div class="wv">
   <div class="wv-intro" data-reveal>
    <h2 id="c1">Same Tradition. Better Working Conditions.</h2>
    <p>UNILOOM reimagines the traditional Changpa backstrap loom, not the craft itself. By transferring the structural demands of weaving to a self-supporting frame, it enables weavers to work indoors while preserving generations of traditional knowledge and technique.</p>
   </div>
   <div class="wv-track">
    <div class="wv-stick">
     <figure>
      <div class="wv-stage">
       <div class="wv-before"><?= picture('home/ba-before', [640, 1300], 'A weaver in a pink head covering using the traditional backstrap loom with stone and wooden supports', 1300, 1487, ['sizes' => $rowSizes]) ?></div>
       <div class="wv-after"><?= picture('home/ba-after', [640, 1080], 'A weaver working at the polished wooden UNILOOM frame indoors, with a partially completed patterned carpet', 1080, 1440, ['sizes' => $rowSizes, 'lazy' => false]) ?></div>
       <span class="wv-shuttle" aria-hidden="true"></span>
      </div>
      <figcaption>
       <span class="fig-no">Fig. 1</span>
       <button type="button" class="wv-name" data-to="0">Traditional Changpa Backstrap Loom</button>
       <button type="button" class="wv-name" data-to="1">UNILOOM</button>
      </figcaption>
      <input class="wv-range" type="range" min="0" max="100" value="0" aria-label="Weave from the traditional loom to UNILOOM">
     </figure>
    </div>
   </div>
  </div>
 </section>

 <section class="col wide rows" aria-label="Weather, income and physics">
  <div>
<?php foreach ($rows as [$no, $file, $widths, $w, $h, $alt, $heading, $text]): ?>
   <div class="row">
    <div class="row-text" data-reveal>
     <h2><?= e($heading) ?></h2>
     <p><?= e($text) ?></p>
    </div>
    <figure data-reveal>
     <div class="frame macro" tabindex="0" role="group" aria-label="Figure <?= $no ?>. Magnifier: hover, or focus and use the arrow keys."><?= picture("home/$file", $widths, $alt, $w, $h, ['sizes' => $rowSizes]) ?></div>
     <figcaption><span class="fig-no">Fig. <?= $no ?></span> <?= e($heading) ?></figcaption>
    </figure>
   </div>
<?php endforeach; ?>
  </div>
 </section>

 <section class="col wide" aria-labelledby="ld">
  <div class="spec" data-reveal>
   <h2 id="ld">Little details about Uniloom</h2>
   <dl>
<?php foreach ($details as $term => $lines): ?>
    <dt><?= e($term) ?></dt>
    <dd><?php foreach ($lines as $line): ?><p><?= e($line) ?></p><?php endforeach; ?></dd>
<?php endforeach; ?>
   </dl>
  </div>
 </section>

 <section class="col wide" id="contact" aria-labelledby="ct">
  <div class="touch">
   <div data-reveal>
    <h2 id="ct">Get in Touch</h2>
    <p>For enquiries about UNILOOM, loom adoption, research collaborations, workshops or media coverage, please get in touch.</p>
   </div>
   <div>
    <?php require __DIR__ . '/includes/contact-form.php'; ?>
   </div>
  </div>
 </section>

 <section class="reel" aria-label="Awards and recognitions, scrolling">
  <div class="head">
   <a class="more more-light" href="<?= e(url('awards')) ?>">View all awards and recognitions</a>
   <button class="ctrl" type="button" data-pause="#strip" data-play="Play logos" data-stop="Pause logos" aria-pressed="false"><?= icon('pause') . icon('play') ?><span class="lab">Pause logos</span></button>
  </div>
  <div class="strip" id="strip">
   <ul class="track">
<?php foreach ($awards as $a): ?>
    <li class="st"><img src="<?= e(asset('img/' . $a['img'])) ?>" width="<?= $a['w'] ?>" height="<?= $a['h'] ?>" alt="<?= e($a['alt']) ?>" loading="lazy" decoding="async"><span><?= e($a['caption']) ?></span></li>
<?php endforeach; ?>
   </ul>
  </div>
 </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
