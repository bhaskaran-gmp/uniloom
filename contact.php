<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'slug'  => 'contact',
    'title' => 'Contact | UNILOOM',
    'css'   => ['contact.css'],
    'js'    => ['contact-form.js'],
];

$email = (string) cfg('contact.public_email');

require __DIR__ . '/includes/head.php';
?>
<main id="main">

 <section class="col wide pg-head" aria-labelledby="ct-h">
  <div data-reveal>
   <h1 id="ct-h">Get in Touch</h1>
   <p class="tbc">Introduction to be supplied by the client</p>
  </div>
 </section>

 <section class="col wide ct" aria-label="Contact form and details">
  <div class="ct-grid">
   <div>
    <?php require __DIR__ . '/includes/contact-form.php'; ?>
   </div>
   <aside class="spec" aria-labelledby="ct-d" data-reveal>
    <h2 id="ct-d">Contact Details</h2>
    <dl>
     <dt>Public email address</dt>
     <dd><?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php else: ?>[Public email address]<?php endif; ?></dd>
     <dt>Social profile links</dt>
     <dd><?php if (array_filter((array) cfg('social'))): require __DIR__ . '/includes/social.php'; else: ?>[Social profile links]<?php endif; ?></dd>
    </dl>
   </aside>
  </div>
 </section>

 <section class="col wide" aria-label="Closing photograph">
  <div class="ct-photo" data-reveal><span>Closing photograph to be supplied</span></div>
 </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
