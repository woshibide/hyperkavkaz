<nav class="column back-to-list" aria-label="<?= esc($label, 'attr') ?>">
  <form action="<?= esc($page->parent()->url(), 'attr') ?>" method="get">
    <button type="submit"><?= esc($label) ?></button>
  </form>
</nav>
