<?php snippet('layout', slots: true) ?>
  <div class="column">
    <?php snippet('page-head') ?>

    <?php if ($page->text()->isNotEmpty()): ?>
      <div class="prose markdown-copy"><?= $page->text()->markdown(['safe' => true, 'breaks' => false]) ?></div>
    <?php endif ?>

    <?php if (V::email($page->email()->value())): ?>
      <p class="about-contact"><?= Html::email($page->email()->value()) ?></p>
    <?php endif ?>
  </div>
<?php endsnippet() ?>
