<?php snippet('layout', slots: true) ?>
  <div class="column">
    <?php snippet('page-head') ?>
    <?php if ($page->text()->isNotEmpty()): ?>
      <?= $page->text()->tiptapText() ?>
    <?php endif ?>
    <?php snippet('newsletter', ['email' => $email, 'error' => $error, 'done' => $done, 'consent' => $consent, 'errorField' => $errorField]) ?>
  </div>
<?php endsnippet() ?>
