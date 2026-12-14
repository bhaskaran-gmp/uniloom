<?php declare(strict_types=1); ?>
<footer class="site-foot">
 <div class="col">
  <div>
   <h2 class="foot-title">Lorem ipsum dolor</h2>
   <p>Maecenas sed diam eget risus varius blandit sit amet non magna. Etiam porta sem malesuada magna mollis euismod.</p>
   <!-- Inactive, as in the approved design, until a mailing list is agreed -->
   <form class="news" aria-disabled="true">
    <div><label for="news-email">Email address</label><input id="news-email" type="email" disabled></div>
    <button class="send" type="submit" disabled>Subscribe</button>
   </form>
  </div>
  <div class="foot-end">
   <?php $socialAll = true; require __DIR__ . '/social.php'; $socialAll = false; ?>
   <p class="mono">&copy; <?= date('Y') ?> Uniloom</p>
  </div>
 </div>
</footer>
<button class="to-top" type="button" aria-label="Back to top" hidden>
 <svg viewBox="0 0 48 48" aria-hidden="true"><circle class="ring" cx="24" cy="24" r="22" pathLength="1"/><path d="M24 33V16M16.500 23.500 24 16l7.500 7.500"/></svg>
</button>
</div>
</body>
</html>
