<?php if ($listeningLinks->isNotEmpty()): ?>
  <ul class="socials" aria-label="Listen">
    <?php foreach ($listeningLinks as $item): ?>
      <li><a href="<?= $item->link()->esc('attr') ?>"><?= $item->label()->esc() ?></a></li>
    <?php endforeach ?>
  </ul>
<?php endif ?>
