<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'        => 'research',
    'title'       => 'The Research | UNILOOM',
    'description' => 'Engineering Mechanics. Indigenous Knowledge. Human-Centred Design.',
    'og_image'    => 'research/iris-stall-1600.jpg',
    'css'         => ['research.css'],
];

$half  = '(min-width: 1100px) 460px, (min-width: 901px) 40vw, calc(100vw - 40px)';
$stage = '(min-width: 901px) 220px, (min-width: 561px) 45vw, 78vw';

// Prototype stages: width and height of the largest file.
$stages = [
    ['01', 800, 641, 'Prototype 01: Ronav seated in a room, pulling a red string attached to a wooden bar on the prototype'],
    ['02', 800, 835, 'Prototype 02: A woman seated on a platform between two metal rails, holding a horizontal bar'],
    ['03', 800, 1085, 'Prototype 03: Ronav with two women, one seated at the prototype loom, on a lawn'],
    ['04', 800, 606, 'Prototype 04: A weaver seated at the wooden prototype loom indoors, with Ronav standing behind her'],
];

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <section class="col wide pg-head" aria-labelledby="rs-h">
  <div data-reveal>
   <h1 id="rs-h">The Research</h1>
   <p class="lead">Engineering Mechanics. Indigenous Knowledge. Human-Centred Design.</p>
  </div>
 </section>

 <!-- IRIS -->
 <section class="band" aria-labelledby="rs-iris">
  <div class="col wide">
   <div class="split split-center">
    <div data-reveal>
     <img class="iris-mark" src="<?= e(asset('img/logos/iris.png')) ?>" width="181" height="240" alt="IRIS National Fair" loading="lazy">
     <h2 id="rs-iris">IRIS National Fair 2026</h2>
     <p class="tagline">National Finalist | Engineering Mechanics</p>
     <p>Following a nationwide selection process, UNILOOM and its associated research were showcased at the IRIS National Fair in Ahmedabad, from 22–24 November 2026.</p>
     <p>The project was presented to scientists, researchers and government dignitaries, including Shri Harsh Sanghavi, Deputy Chief Minister of Gujarat, and the Minister of Science and Technology.</p>
     <p>Engagement with the scientific community opened up new avenues of investigation, informing the next phase of UNILOOM's research and development.</p>
    </div>
    <?= figure(1, ['research/iris-stall', [800, 1600], 'Ronav at his IRIS National Fair exhibition stall, speaking with a group of visiting students beside the research poster', 1600, 948, $half], '') ?>
   </div>
  </div>
 </section>

 <!-- 01 -->
 <section class="col wide" aria-labelledby="rs-field">
  <div class="split split-center media-left">
   <div data-reveal>
    <div class="chap-head"><span class="num">01</span><h2 id="rs-field">Field Research</h2></div>
    <p>The development of UNILOOM brought together fieldwork in Ladakh, indigenous weaving knowledge and an investigation into the mechanics of the traditional Changpa loom.</p>
   </div>
   <?= figure(1, ['research/field', [640, 1086], 'Ronav and a weaver examining rolled and folded handwoven carpets laid out on a table', 1086, 724, $half], 'Understanding the end production') ?>
  </div>
 </section>

 <!-- 02 -->
 <section class="band" aria-labelledby="rs-design">
  <div class="col wide">
   <div>
    <div data-reveal>
     <div class="chap-head"><span class="num">02</span><h2 id="rs-design">Designing With the Weavers</h2></div>
     <p>Four stages of prototyping, informed by continuous feedback from experienced weavers and Ms Sonam Angmo, shaped the development of UNILOOM.</p>
    </div>
    <ol class="stages" aria-label="Four stages of prototyping and consultation">
<?php foreach ($stages as [$no, $w, $h, $alt]): ?>
     <li data-reveal>
      <p class="stage-h"><span class="dot"></span>Prototype <?= e($no) ?><span class="ln"></span></p>
      <?= figure((int) $no, ["research/proto-$no", [400, 800], $alt, $w, $h, $stage], '') ?>
     </li>
<?php endforeach; ?>
    </ol>
   </div>
  </div>
 </section>

 <!-- 03 -->
 <section class="col wide" aria-labelledby="rs-impact">
  <div class="split split-center">
   <div data-reveal>
    <div class="chap-head"><span class="num">03</span><h2 id="rs-impact">Engineering for Social Impact</h2></div>
    <div class="logos">
     <img src="<?= e(asset('img/logos/social-impact-award.svg')) ?>" width="323" height="146" alt="Social Impact Award India" loading="lazy">
     <img src="<?= e(asset('img/logos/impact-hub-hyderabad.png')) ?>" width="556" height="166" alt="Impact Hub Hyderabad" loading="lazy">
    </div>
    <p class="tagline">Social Impact Award India 2026 | National Finalist</p>
    <p>At 16, I was the youngest finalist in the Accessibility, Disability Inclusion &amp; Education category of the Social Impact Award India 2026.</p>
    <p>Through mentorship at Impact Hub Hyderabad, UNILOOM expanded its design objectives to encompass affordability, portability, inclusivity and adaptability.</p>
    <p><a class="ext" href="https://india.socialimpactaward.net/project/uniloom/" target="_blank" rel="noopener noreferrer">View UNILOOM on Social Impact Award India <span aria-hidden="true">&#8599;</span><span class="sr"> (opens in a new tab)</span></a></p>
   </div>
   <?= figure(1, ['research/sia-finalists', [640, 1200], 'Social Impact Award India 2026 finalist announcement for the Accessibility, Disability Inclusion and Education category, listing six finalists with their ages, including Ronav Pai Panemangalore (16) of Uniloom, Bengaluru', 1200, 1187, $half], '') ?>
  </div>
 </section>

 <!-- 04 -->
 <section class="col wide rs-last" aria-labelledby="rs-valid">
  <div data-reveal>
   <div class="chap-head"><span class="num">04</span><h2 id="rs-valid">Experimental Validation</h2></div>
   <p>Three phases of experimental research evaluated UNILOOM's mechanical performance and practical application, culminating in six weavers successfully completing carpet panels indoors.</p>
   <a class="more" href="<?= e(url('loom')) ?>">Next: The Loom</a>
  </div>
 </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
