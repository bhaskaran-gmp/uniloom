<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'        => 'story',
    'title'       => 'The Story | UNILOOM',
    'description' => '9 out of 10 times my mom asks me to go somewhere for shopping, I dodge the question or make excuses. This is the story of the 10th time.',
    'og_image'    => 'story/ame-loom-844.jpg',
    'css'         => ['story.css'],
    'js'          => ['story.js'],
];

// Letter of adoption: the link shows only once the PDF is uploaded here.
$letterFile = 'docs/letter-of-adoption-17-november-2026.pdf';
$hasLetter  = is_file(__DIR__ . '/assets/' . $letterFile);

$sizes = '(min-width: 1250px) 300px, (min-width: 900px) 24vw, calc(100vw - 40px)';

// Chapters. Text is the client's approved copy; 'title_html' keeps the strike-through.
$chapters = [
    [
        'id' => 'ch01', 'title' => 'Where It Began', 'title_html' => 'Where It Began',
        'img' => ['story/ame-loom', [480, 844], 'Me wearing the backstrap loom at AME Studio while two women help me out of it', 844, 1446, $sizes],
        'body' => <<<'HTML'
<p>We needed to buy curtains for our new home, and my mom dragged me to AME, a textile studio run by Ms Geethica Naidu. I wandered off and found myself in a room with different types of wooden looms. I decided to try one that looked ancient. Mimicking the woman in the photograph in front of me, I put on the backstrap. Moments later, I was stuck. It took three people to get me out of it.</p>
<p>One of them told me I wore it the wrong way; I wasn't supposed to be standing. Petrified that I'd ruined something, I apologised. Ms Geethica was kind enough not to make a big deal of it. She told me it was called a sked thag, a traditional Ladakhi handloom that women used outdoors.</p>
<p>“They don't stand this way. They sit with their backs upright,” she said. “The backstrap helped them keep the threads tight while weaving full-sized carpets.”</p>
<p>I looked at the carpet. It was massive, large enough to fit under an eight-seater dining table.</p>
<p>“They make that with this?” I asked, pointing at the loom. “I've only worn it for a few minutes and my back already hurts.”</p>
<p>“Yes,” said Ms Geethica. The three weavers in the room nodded along.</p>
<p>“But those women are used to it,” she added.</p>
HTML,
    ],
    [
        'id' => 'ch02', 'title' => 'Following the White Rabbit Goat', 'title_html' => 'Following the White <s>Rabbit</s> Goat',
        'img' => ['story/goat', [480, 724], 'A white Ladakhi goat kid on a stone wall, with a hand held out below', 724, 1086, $sizes],
        'body' => <<<'HTML'
<p>I went back to AME to see Ms Geethica’s Ladakhi exhibition. I remember the dotted floor and the long photographs hanging from above, each rich in detail. Herds of goats coming down the mountains, women with rough hands dressed in deep maroon robes, sheepskin capes and beautiful turquoise and coral jewellery. I was fascinated by how different their world was from mine.</p>
<p>So when my parents were discussing where to go for the summer holidays, I jumped in and suggested Ladakh. Luckily, everyone agreed.</p>
<p>In Leh, I attended the Pashmina Trail workshop conducted by Ms Sonam Angmo of LENA Studio. I learnt that pashmina comes from the Changthangi goat, reared by the Changpa community, the very same community whose women use the backstrap loom I'd tried at AME.</p>
<p>Mr Jigmet Wangchuck explained how closely goat herding and weaving were linked. The less the women could weave during the colder months, the less their families could earn, making it increasingly difficult to sustain their traditional way of life. He believed there were only 12 families left practising this way of life in the community we were discussing. I couldn't believe that one of the most expensive textiles in the world came from a community struggling to sustain its livelihood.</p>
HTML,
    ],
    [
        'id' => 'ch03', 'title' => 'Maybe When You Grow Up?', 'title_html' => 'Maybe When You Grow Up?',
        'img' => ['story/outdoor-loom', [480, 724], 'A traditional outdoor loom with long colourful warp threads, with weavers standing behind it', 724, 1086, $sizes],
        'body' => <<<'HTML'
<p>Ms Sonam explained that it would make a huge difference if the women could weave indoors during the colder months, either in a studio or inside their rebo, their traditional tent. But she couldn't think of a solution. The traditional loom relied on boulders and metal stakes to hold it in place. Definitely not indoor-friendly.</p>
<p><span class="qt">“Maybe when you grow up, you can help us,”</span> she said.</p>
<p>I was only half listening by then because I was already thinking about the mechanics of the loom. Why did the women need boulders to hold it down? Why did they need to use their backs to keep the threads tight? Why couldn't the loom do it instead?</p>
HTML,
    ],
    [
        'id' => 'ch04', 'title' => 'From Idea to Prototype', 'title_html' => 'From Idea to Prototype',
        'img' => ['story/prototype', [480, 768], 'Me shaping a wooden prototype part with a pencil and block in a workshop', 768, 1024, $sizes],
        'body' => <<<'HTML'
<p>Back in Bangalore, I started working on a wooden frame that could take over some of the work that the weaver's body was doing, without changing the way she wove.</p>
<p>A few months and four prototypes later, I had a design that the weavers were happy with, and we could finally move on to testing it under actual production conditions.</p>
HTML,
    ],
    [
        'id' => 'ch05', 'title' => 'Back Where It Began', 'title_html' => 'Back Where It Began',
        'img' => ['story/indoor-loom', [480, 1000], 'Three people posed behind a loom with white warp threads in an indoor studio', 1000, 1332, $sizes],
        'body' => <<<'HTML'
<p>By November 2026, the weavers at AME Studio had successfully woven carpets indoors using UNILOOM. On the 17th of November, I received a letter from Ms Geethica expressing her intention to adopt the loom at AME and work with me to bring it to more weaving communities.</p>
<p>It was quite something to see my loom in the same studio where, a year and a half earlier, it had taken three people to get me out of one.</p>
<p class="fin">I'm glad I went shopping that day.</p>
HTML,
    ],
];

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <!-- Opening -->
 <section class="col st-open" aria-labelledby="st-h">
  <div data-reveal>
   <h1 id="st-h">From Fibre to Frame</h1>
   <p class="lead">9 out of 10 times my mom asks me to go somewhere for shopping, I dodge the question or make excuses. This is the story of the 10th time.</p>
  </div>
 </section>

 <!-- Chapter bar: links work without JavaScript; story.js marks the current chapter -->
 <nav class="chapters" aria-label="Story chapters">
  <div class="wheel" aria-hidden="true">
   <svg viewBox="0 0 40 40" focusable="false">
    <circle class="th" cx="20" cy="20" r="16"/><circle class="ar" id="st-arc" cx="20" cy="20" r="16"/>
    <circle class="dt" cx="20.00" cy="4.00" r="3.2"/><circle class="dt" cx="35.22" cy="15.06" r="3.2"/><circle class="dt" cx="29.40" cy="32.94" r="3.2"/><circle class="dt" cx="10.60" cy="32.94" r="3.2"/><circle class="dt" cx="4.78" cy="15.06" r="3.2"/>
   </svg>
  </div>
  <ol class="chips">
<?php foreach ($chapters as $i => $c): ?>
   <li><a class="chip" href="#<?= e($c['id']) ?>" aria-label="Chapter <?= $i + 1 ?>: <?= e($c['title']) ?>"><b><?= sprintf('%02d', $i + 1) ?></b><?= $c['title_html'] ?></a></li>
<?php endforeach; ?>
  </ol>
 </nav>

<?php foreach ($chapters as $i => $c): $n = $i + 1; ?>
 <article class="col chap" id="<?= e($c['id']) ?>" aria-labelledby="<?= e($c['id']) ?>-h">
  <div class="split split-center split-23<?= $i % 2 ? ' rev' : '' ?>">
   <?= figure($n, $c['img'], '') ?>
   <div>
    <div class="chap-head" data-reveal><span class="num"><?= sprintf('%02d', $n) ?></span><h2 id="<?= e($c['id']) ?>-h" tabindex="-1"><?= $c['title_html'] ?></h2></div>
    <div class="chap-body" data-reveal>
<?= $c['body'] ?>
<?php if ($n === count($chapters) && $hasLetter): ?>
     <a class="more" href="<?= e(asset($letterFile)) ?>" download>Letter of Adoption — 17 November 2026</a>
<?php endif; ?>
    </div>
   </div>
  </div>
 </article>
<?php endforeach; ?>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
