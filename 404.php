<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = ['slug' => '404', 'title' => 'Page not found | UNILOOM', 'description' => ''];
require __DIR__ . '/includes/head.php';
?>
<main id="main">
 <section class="col">
  <div>
   <h1>Page not found</h1>
   <p>This page is not ready yet, or the address has changed.</p>
   <a class="more" href="<?= e(url()) ?>">Back to the home page</a>
  </div>
 </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
