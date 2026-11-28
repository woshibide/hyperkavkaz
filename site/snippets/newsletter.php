<?php
/**
 * Newsletter sign-up form. Posts to the newsletter page, whose controller handles it.
 *
 * @var string      $email
 * @var string|null $error
 * @var bool        $done
 * @var bool        $consent
 * @var string|null $errorField
 */
$email   ??= '';
$error   ??= null;
$done    ??= false;
$consent ??= false;
$errorField ??= null;

if (!$newsletter = page('newsletter')) {
  return;
}
$preview = option('hyperkavkaz.preview');
?>
<section id="newsletter" aria-label="Newsletter sign-up">
  <?= $newsletter->signupcopy()->kirbytext() ?>
  <?php if ($done): ?>
    <p role="status">Thanks. Your request has been received.</p>
  <?php else: ?>
    <form method="post" action="<?= $newsletter->url() ?>#newsletter">
      <div class="newsletter-consent">
        <input
          id="newsletter-consent"
          type="checkbox"
          name="consent"
          value="yes"
          required<?= $preview ? ' disabled' : '' ?>
          <?= $consent ? 'checked' : '' ?>
          <?= $errorField === 'consent' ? 'aria-invalid="true"' : '' ?>
          aria-describedby="newsletter-error"
        >
        <span>
          <label for="newsletter-consent">I agree to receive emails from HYPERKAVKAZ about new releases and events.</label>
          <?php if ($privacy = page('privacy')): ?>
            Read our <a href="<?= esc($privacy->url(), 'attr') ?>">Privacy policy</a>.
          <?php endif ?>
        </span>
      </div>
      <div class="newsletter-entry">
        <input
          id="newsletter-email"
          aria-label="Email address"
          placeholder="Email address"
          type="email"
          size="54"
          name="email"
          autocomplete="email"
          spellcheck="false"
          required<?= $preview ? ' disabled' : '' ?>
          value="<?= esc($email, 'attr') ?>"
          <?= $errorField === 'email' ? 'aria-invalid="true"' : '' ?>
          aria-describedby="newsletter-error"
        >
        <button type="submit"<?= $preview ? ' disabled' : '' ?>>Subscribe</button>
      </div>
      <div class="visually-hidden" aria-hidden="true">
        <label for="newsletter-website">Leave this field empty</label>
        <input id="newsletter-website" type="text" name="website" tabindex="-1" autocomplete="off">
      </div>
      <p id="newsletter-error" aria-live="polite"><?= esc($error ?? '') ?></p>
    </form>
  <?php endif ?>
</section>
