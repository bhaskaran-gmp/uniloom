<?php
/**
 * Contact form, shared by the home page and the contact page.
 * Works with JavaScript (sent in the background) and without it (normal post
 * and redirect back here with ?sent=1 or ?error=code).
 */
declare(strict_types=1);

require_once __DIR__ . '/contact.php';

$formStatus = null;
if (isset($_GET['sent'])) {
    $formStatus = ['ok' => true, 'text' => 'Thank you for getting in touch.'];
} elseif (isset($_GET['error'])) {
    $formStatus = ['ok' => false, 'text' => contact_error_text((string) $_GET['error'])];
}
$action = base_path() . '/contact-send.php';
?>
<form id="cf" class="cf" method="post" action="<?= e($action) ?>" novalidate autocomplete="on" data-reveal<?= ($formStatus && $formStatus['ok']) ? ' hidden' : '' ?>>
 <input type="hidden" name="token" value="<?= e(form_token('contact')) ?>">
 <input type="hidden" name="return" value="<?= e(($GLOBALS['page']['slug'] ?? '') === '' ? '/' : '/' . $GLOBALS['page']['slug']) ?>">
 <div class="two">
  <div class="fld">
   <label for="cf-name">Name <span class="req" aria-hidden="true">*</span></label>
   <input id="cf-name" name="name" type="text" autocomplete="name" required aria-required="true" placeholder="Name" maxlength="120" aria-describedby="cf-name-e">
   <span class="err" id="cf-name-e"></span>
  </div>
  <div class="fld">
   <label for="cf-org">Organisation <span class="opt">(optional)</span></label>
   <input id="cf-org" name="organisation" type="text" autocomplete="organization" placeholder="Organisation" maxlength="160">
  </div>
 </div>
 <div class="fld">
  <label for="cf-email">Email <span class="req" aria-hidden="true">*</span></label>
  <input id="cf-email" name="email" type="email" autocomplete="email" inputmode="email" required aria-required="true" placeholder="Email" maxlength="200" aria-describedby="cf-email-e">
  <span class="err" id="cf-email-e"></span>
 </div>
<?php if (($GLOBALS['page']['slug'] ?? '') === 'contact'): ?>
 <div class="fld">
  <label for="cf-type">Enquiry Type</label>
  <select id="cf-type" name="enquiry_type">
   <option value="" selected disabled>Select an enquiry type</option>
<?php foreach ((array) cfg('contact.enquiry_types', []) as $type): ?>
   <option><?= e($type) ?></option>
<?php endforeach; ?>
  </select>
 </div>
<?php endif; ?>
 <div class="fld">
  <label for="cf-msg">Message<span class="req" aria-hidden="true">*</span></label>
  <textarea id="cf-msg" name="message" required aria-required="true" placeholder="Message" maxlength="5000" aria-describedby="cf-msg-e"></textarea>
  <span class="err" id="cf-msg-e"></span>
 </div>
 <div class="hp" aria-hidden="true">
  <label for="cf-website">Leave this field empty</label>
  <input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
 </div>
 <div class="cf-actions">
  <button class="send" type="submit">Send Message</button>
  <span class="cf-status<?= ($formStatus && !$formStatus['ok']) ? ' bad' : '' ?>" id="cf-status" role="status" aria-live="polite"><?= ($formStatus && !$formStatus['ok']) ? e($formStatus['text']) : '' ?></span>
 </div>
</form>
<p class="thanks" id="cf-ok" role="status" tabindex="-1"<?= ($formStatus && $formStatus['ok']) ? '' : ' hidden' ?>>Thank you for getting in touch.</p>
