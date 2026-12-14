<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'        => 'about',
    'title'       => 'About Me | UNILOOM',
    'description' => "Hi! I'm Ronav. I'm 16 and I'm in Grade 11. For the past year and a half, I've been obsessed with Ladakhi looms. And I'm not even from Ladakh.",
    'og_image'    => 'about/ronav-portrait-1200.jpg',
    'css'         => ['about.css'],
    'preload'     => [
        ['href' => asset('img/about/ronav-portrait-640.webp'), 'as' => 'image', 'type' => 'image/webp'],
    ],
];

// Image sizes for the layout: half column, full column.
$half = '(min-width: 1100px) 432px, (min-width: 901px) 40vw, (min-width: 500px) 460px, calc(100vw - 40px)';
$full = '(min-width: 1220px) 936px, (min-width: 1000px) calc(100vw - 390px), calc(100vw - 40px)';

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <!-- Intro -->
 <section class="col ab-open" aria-labelledby="ab-h">
  <div class="split split-center">
   <div data-reveal>
    <h1 id="ab-h">About Me</h1>
    <p class="nm">Ronav Pai</p>
    <p class="lead">Hi! I'm Ronav. I'm 16 and I'm in Grade 11. I love football, basketball and spending time out with my friends. But for the past year and a half, I've been obsessed with Ladakhi looms. And I'm not even from Ladakh.</p>
   </div>
   <div class="portrait" data-reveal>
    <?= picture('about/ronav-portrait', [640, 1200], 'Portrait of Ronav Pai, seated against a plastered wall, smiling at the camera', 1200, 1500, ['sizes' => $half, 'lazy' => false, 'fetchpriority' => 'high']) ?>
   </div>
  </div>
 </section>

 <!-- Making Things -->
 <section class="col" aria-labelledby="ab-make">
  <div>
   <div class="split split-center">
    <div data-reveal>
     <h2 id="ab-make" class="kicker">Making Things</h2>
     <p class="lead">Let me tell you how I got here. When I was a kid, I was really into construction sets, Lego and puzzles. I was 9 when I started woodworking for the first time at a workshop called ThinkHappy. I spent so much of my time building things that my parents, aunts and uncles thought I'd end up being an engineer for sure. For a long time, I thought so too.</p>
    </div>
    <?= figure(1, ['about/woodworking-child', [640, 768], 'Ronav as a young child in a woodworking workshop, wearing a face shield and sanding a board', 768, 1024, $half], 'The first thing I made was a box') ?>
   </div>
   <div class="split stagger">
    <div>
     <p data-reveal>I spent months making wooden chairs for our house, large wooden storage boxes for my mom and grandmom, and toys as well. I got a lot of encouragement and praise at first, but then I noticed that no one was actually using them.</p>
     <?= figure(2, ['about/wooden-chair', [640, 958], 'Ronav seated on a wooden chair he made, in front of wooden louvred doors', 958, 1280, $half], "2 months of woodworking. I'm the only one who used it.") ?>
    </div>
    <div class="low">
     <p data-reveal>I also built a goalkeeper for my younger brother so that he could practise his shots even when I wasn't at home.</p>
     <?= figure(3, ['about/goalkeeper-brother', [640, 1200], "Ronav's younger brother with arms outstretched, smiling, beside the goalkeeper Ronav built", 1200, 1600, $half], "A goalkeeper for when I'm not around.") ?>
    </div>
   </div>
  </div>
 </section>

 <!-- How people work -->
 <section class="band" aria-labelledby="ab-people">
  <div class="col">
   <div>
    <div class="split split-center split-media-first">
     <h2 id="ab-people" data-reveal>I used to want to know how things worked.<br>Now I want to know how people work.</h2>
     <?= figure(4, ['about/accessibility-steps', [640, 1200], 'The accessibility steps with a steel handrail leading up to the front door of the house', 1200, 1600, $half], 'The steps my dad and I built for my granddad.') ?>
     <p class="say" data-reveal>My granddad had a stroke when I was 13. My dad and I built accessibility steps for him leading to our house. He still uses them to this day.</p>
    </div>
   </div>
  </div>
 </section>

 <!-- Listening -->
 <section class="col" aria-labelledby="ab-listen">
  <div>
   <div class="split split-center wide-text">
    <div data-reveal>
     <h2 id="ab-listen" class="kicker">The One Time it Pays to be Quiet &amp; Listen</h2>
     <p class="lead">I learnt photography from Philip Ross, a wildlife photographer from Outback. One of the first things he taught me was to be still and listen. When you're out in the wild, the last thing you want to do is disturb the animal you're trying to photograph. You have to be patient and pay attention to what's happening around you.</p>
    </div>
    <?= figure(5, ['about/childhood-wildlife', [640, 1200], 'Young Ronav on a safari vehicle, camera in hand, looking out at the forest', 1200, 1760, $half], 'Kabini, Karnataka, India 2019.', 'fig-small') ?>
   </div>
   <?= figure(6, ['about/wildlife-landscape', [900, 1800], 'Ronav seen from behind, photographing wildlife on the open grassland from a safari vehicle', 1800, 1350, $full], 'Amboseli Park, Kenya, 2024', 'fig-wide') ?>
   <div class="text-block" data-reveal>
    <p>When I started photographing people, I learned to pay attention to the little things. I'd ask them questions while shooting. You'd be surprised, but all it takes is a couple of simple questions and you'll hear the whole story about people's background.</p>
    <p>It's much more interesting to learn how people work, than things themselves.</p>
   </div>
   <?= figure(7, ['about/nyima-aunty-nubra', [900, 1800], 'Nyima Aunty, in traditional Ladakhi dress and a turquoise headdress, spinning wool by a sunlit window in Nubra, Ladakh', 1800, 1200, $full], 'Photograph of Nyima Aunty from Nubra, Ladakh in 2026. This photo won a UNESCO 1st Place Honorable Mention.', 'fig-wide') ?>
  </div>
 </section>

 <!-- Close -->
 <section class="col ab-close" aria-label="Next">
  <div data-reveal>
   <p class="say">So how did I get on to Ladakhi looms? You can guess.<br>Because somebody needed them.</p>
   <a class="more" href="<?= e(url('story')) ?>">Read the Story of Uniloom</a>
  </div>
 </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
