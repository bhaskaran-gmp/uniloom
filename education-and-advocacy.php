<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'        => 'education-and-advocacy',
    'title'       => 'Education & Advocacy | UNILOOM',
    'description' => 'Bringing culture, economics, physics and indigenous craftsmanship into the classroom.',
    'og_image'    => 'education/classroom-1600.jpg',
    'css'         => ['education.css'],
];

$half   = '(min-width: 1100px) 520px, (min-width: 901px) 46vw, calc(100vw - 40px)';
$wideTile = '(min-width: 761px) 420px, 100vw';
$tile     = '(min-width: 761px) 300px, 66vw';

// Gallery: [file, widths, largest width, height, alt, caption]
$gallery = [
    ['aditi', 1400, 872, 'Students and a weaver gathered around the loom in a classroom.', 'Mallya Aditi International School, September 2, 2026.'],
    ['vu-delegates-crop', 872, 607, 'Vidyashilp University delegates observing the workshop at VSA.', 'Vidyashilp University delegates at the VSA, September 17, 2026.'],
    ['academy', 900, 1598, 'Students stand around the loom during the workshop.', 'Vidyashilp Academy, September 17, 2026.'],
    ['amruthahalli', 900, 1200, 'Students gather around a seated participant at the loom.', 'Amruthahalli Government School, October 16, 2026.'],
    ['maralakunte', 900, 1200, 'Students try weaving at the traditional loom.', 'Maralakunte Government Higher Primary School, October 16, 2026.'],
    ['harohalli', 1100, 881, 'Students gathered around the loom during the Harohalli Government School workshop.', 'Harohalli Government School, October 22, 2026.'],
];

// Institutions: [logo file or '', name, width, height]
$institutions = [
    ['aditi.png', 'Mallya Aditi International School', 430, 200],
    ['bms.jpg', 'BMS College of Engineering', 1039, 194],
    ['vidyashilp-academy.svg', 'Vidyashilp Academy', 150, 56],
    ['vidyashilp-university.png', 'Vidyashilp University', 300, 109],
    ['', 'Amruthahalli Government School', 0, 0],
    ['', 'Maralakunte Government Higher Primary School', 0, 0],
    ['', 'Harohalli Government School', 0, 0],
];

/** Film that downloads only when someone presses play. */
$film = static function (string $file, string $label, string $caption, string $poster = ''): string {
    return '<figure class="movie" data-reveal>'
        . '<video controls preload="none" playsinline width="480" height="854" poster="' . e(asset('img/education/' . ($poster ?: "$file-poster.webp"))) . '"'
        . ' src="' . e(asset("video/$file.mp4")) . '" aria-label="' . e($label) . '"></video>'
        . '<figcaption>' . $caption . '</figcaption></figure>';
};

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <section class="col wide pg-head" aria-labelledby="ed-h">
  <div data-reveal>
   <h1 id="ed-h">Education &amp; Advocacy</h1>
   <p class="lead">Bringing culture, economics, physics and indigenous craftsmanship into the classroom.</p>
   <nav class="index" aria-label="Page sections">
    <a href="#exhibit">Educating Across Disciplines</a>
    <a href="#communities">Reaching Across Communities</a>
    <a href="#mobilising">Mobilising Others</a>
   </nav>
  </div>
 </section>

 <!-- 01 The exhibit -->
 <section class="band" id="exhibit" aria-labelledby="ex-h">
  <div class="col wide">
   <div>
    <div data-reveal>
     <p class="tagline">01 — The What's Worth More Exhibit</p>
     <h2 id="ex-h">Craft, Culture &amp; Capital</h2>
    </div>
    <div class="split">
     <div data-reveal>
      <p class="say">Why are we willing to pay ₹20,000 for a branded jacket but question the price of a handmade textile? Who decides what people's work is worth?</p>
      <p>I developed the What's Worth More Exhibit with my economics teacher, Ms Neetika Khurana, who encouraged me to explore the economic dimensions of my work with the Changpa community.</p>
      <p>With her encouragement, I approached <a href="https://raisinadialogue.org/contributors/?a_id=160" target="_blank" rel="noopener noreferrer">Ms Nisha Holla</a>, a technology, economics and public policy researcher, Visiting Fellow at the Observer Research Foundation and Research Fellow at 3one4 Capital.</p>
     </div>
     <div class="questions" data-reveal>
      <p>Together, we developed the academic brief around three central questions:</p>
      <ol>
       <li>What role does the craft economy play in India's employment, livelihoods and economic future?</li>
       <li>How do branding, consumer behaviour and market demand influence what artisans earn?</li>
       <li>How can our everyday purchasing decisions contribute to sustainability?</li>
      </ol>
     </div>
    </div>
    <p class="joined" data-reveal>I brought together Ms Holla and two Ladakhi weavers, Ms Dolma and Ms Yangchan, combining expert talks, live demonstrations and hands-on learning. Ms Holla led the discussion on craft economics while the weavers demonstrated the skill and effort behind handmade textiles.</p>

    <div class="timeline" data-progress="0.6">
     <div class="milestone">
      <?= figure(1, ['education/classroom', [800, 1600], 'Ronav presenting in his classroom beside the projection screen, with textiles displayed in front of him.', 1600, 909, $half], "The First What's Worth More Exhibit at my school") ?>
      <div data-reveal>
       <h3>Where It Began</h3>
       <p class="count"><span class="numeral" data-count="33">33</span> <span>Students</span></p>
       <p>The exhibit began as a classroom session at my school, Mallya Aditi International.</p>
      </div>
     </div>
     <div class="milestone flip">
      <div data-reveal>
       <h3>Expanding the Conversation</h3>
       <p class="count"><span class="numeral" data-count="65">65</span> <span>Students</span></p>
       <p>The second session expanded the conversation to 65 students, including 22 undergraduates, with a university professor and dean in attendance.</p>
       <ul class="attendees">
        <li><strong data-count="22">22</strong> undergraduates</li>
        <li><strong>1</strong> university professor</li>
        <li><strong>1</strong> university dean in attendance</li>
       </ul>
      </div>
      <?= $film('expert-talk', "Ms Nisha Holla's talk and exhibit",
          '<span>' . e('Craft, Culture & Capital — Expert Talk and Exhibit.') . '</span><span>' . e('Ms Holla addresses 66 high school seniors and 22 undergraduates.') . '</span>',
          'holla-900.webp') ?>
     </div>
    </div>
   </div>
  </div>
 </section>

 <!-- 02 Communities -->
 <section class="col wide" id="communities" aria-labelledby="co-h">
  <div>
   <div data-reveal>
    <p class="tagline">02 — Reaching Across Communities</p>
    <h2 id="co-h">Empathise. Try. Build.</h2>
   </div>
   <div class="split">
    <p data-reveal>With a positive response from the first class session, I decided to take the What's Worth More Exhibit beyond just my school. Over time, I was fortunate to have the Exhibit expand into public schools, private schools and universities.</p>
    <p data-reveal>I structured the workshops around two objectives: getting students to understand the lives and challenges of indigenous weavers, and giving them the opportunity to experience traditional weaving themselves.</p>
   </div>

   <div class="try">
    <div data-reveal>
     <h3>Empathise</h3>
     <p>Through talks, discussions and interactions with Ladakhi weavers, students learn about indigenous cultures, traditional craftsmanship and the challenges of sustaining artisan livelihoods.</p>
     <h3>Try</h3>
     <p>I get students to sit at the traditional loom and try weaving themselves. They experience firsthand the mechanics, skill, patience and physical effort involved in making a textile. Spoiler alert: Everyone who tried the loom got a mild back pain.</p>
    </div>
    <?= $film('students-weaving', 'Live weaving demonstration', e('Students experiencing traditional Changpa weaving firsthand.')) ?>
   </div>

   <h3 class="subhead" data-reveal>Participating Schools &amp; Universities</h3>
   <div class="gallery">
<?php foreach (array_chunk($gallery, 3) as $r => $row): ?>
    <div class="grow">
<?php foreach ($row as $i => [$file, $w, $h, $alt, $caption]): ?>
     <?= figure($r * 3 + $i + 2, ["education/gallery-$file", [480, $w], $alt, $w, $h, $w / $h > 1 ? $wideTile : $tile], $caption) ?>

<?php endforeach; ?>
    </div>
<?php endforeach; ?>
   </div>

   <div class="reach" data-reveal>
    <h3>From One Classroom to Five Institutions</h3>
    <dl>
     <div><dt>Students Reached</dt><dd data-count="180">180</dd></div>
     <div><dt>Educational Institutions</dt><dd data-count="5">5</dd></div>
    </dl>
   </div>
  </div>
 </section>

 <section class="reel" aria-labelledby="in-h">
  <div class="head">
   <h2 id="in-h">Participating Institutions</h2>
   <button class="ctrl" type="button" data-pause="#marks" data-play="Play logos" data-stop="Pause logos" aria-pressed="false"><?= icon('pause') . icon('play') ?><span class="lab">Pause logos</span></button>
  </div>
  <div class="strip" id="marks">
   <ul class="track">
<?php foreach ($institutions as [$logo, $name, $w, $h]): ?>
<?php if ($logo !== ''): ?>
    <li class="st"><img src="<?= e(asset("img/logos/$logo")) ?>" width="<?= $w ?>" height="<?= $h ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async"></li>
<?php else: ?>
    <li class="st"><span class="name"><?= e($name) ?></span></li>
<?php endif; ?>
<?php endforeach; ?>
   </ul>
  </div>
 </section>

 <!-- 03 Mobilising -->
 <section class="col wide" id="mobilising" aria-labelledby="mo-h">
  <div>
   <div data-reveal>
    <p class="tagline">03 — Mobilising Others</p>
    <h2 id="mo-h">From Awareness to Action</h2>
    <p>Having introduced students to the challenges faced by Changpa weavers, I am now mobilising others to become part of the solution.</p>
   </div>
   <p class="sequence" data-reveal><span>Empathise</span> <i aria-hidden="true">→</i> <span>Try</span> <i aria-hidden="true">→</i> <strong>Build</strong></p>

   <div class="winter" data-reveal>
    <h3>Winter Program 2026 - Coming Soon!</h3>
    <div class="split">
     <div><h4>Build a Loom</h4><p>Students will learn to build UNILOOMs for weaving communities.</p></div>
     <div><h4>Fundraising</h4><p>Students will raise funds to make UNILOOM accessible to more weavers.</p></div>
    </div>
   </div>

   <div class="group frame natural" data-reveal>
    <?= picture('education/group', [800, 1600], 'Students and adults gathered for a group photograph.', 1600, 1200, ['sizes' => '(min-width: 1100px) 936px, 100vw']) ?>
   </div>
   <p class="invite" data-reveal>Join me this winter to build looms and raise funds so that more Changpa weavers can earn income throughout the year.</p>
   <a class="more" href="<?= e(url('awards')) ?>">Awards &amp; Recognition</a>
  </div>
 </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
