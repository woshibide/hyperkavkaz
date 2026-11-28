<!doctype html>
<html lang="en">
<head>
  <?php
    $stylesheet = asset('assets/css/main.css');
    $styles = [$stylesheet->url() . '?v=' . hash_file('xxh3', $stylesheet->root())];
    if (asset('assets/fonts/ABCAreal-Regular.woff2')->exists()) {
      $styles[] = url('assets/css/areal.css');
    }
  ?>
  <?= htmlhead()
    ->recommended_minimum()
    ->title(($page->isHomePage() ? '' : $page->title()->esc() . ' | ') . $site->title()->esc())
    ->link_css($styles)
    ->meta_robots(option('hyperkavkaz.preview') ? 'noindex, nofollow' : null)
    ->link_canonical(option('hyperkavkaz.preview') && $page->isErrorPage() ? [] : [$page->url()])
  ?>
  <?php snippet('three-import-map') ?>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <?php
    $brandLabel = 'www.hyperkavkaz.vip';
    $listeningLinks = $site->listeninglinks()->toStructure();
  ?>
  <header class="site-header">
    <a class="brand" href="<?= esc($site->url(), 'attr') ?>" translate="no"<?= $page->isHomePage() ? ' aria-current="page"' : '' ?>><?= esc($brandLabel) ?></a>
    <?php snippet('listening-links', ['listeningLinks' => $listeningLinks]) ?>
    <?php if (($items = $site->children()->listed())->isNotEmpty()): ?>
      <nav class="site-nav" aria-label="Main">
        <ul>
          <?php foreach ($items as $item): ?>
            <li><a href="<?= $item->url() ?>"<?= $item->isActive() ? ' aria-current="page"' : ($item->isOpen() ? ' aria-current="true"' : '') ?>><?= $item->title()->esc() ?></a></li>
          <?php endforeach ?>
        </ul>
      </nav>
    <?php endif ?>
  </header>

  <main id="main">
    <?= $slot ?>
  </main>

  <footer class="site-footer">
    <a class="brand" href="<?= esc($site->url(), 'attr') ?>" translate="no"><?= esc($brandLabel) ?></a>
    <?php if ($page->intendedTemplate()->name() !== 'newsletter'): ?>
      <?php snippet('newsletter') ?>
    <?php endif ?>

    <?php
    // Filled in the Panel, Site > Settings. Empty ones are left out.
    $socials = array_filter([
      'Bandcamp'   => $site->bandcamp(),
      'Instagram'  => $site->instagram(),
      'YouTube'    => $site->youtube(),
      'SoundCloud' => $site->soundcloud(),
      'Telegram'   => $site->telegram(),
    ], fn ($url) => $url->isNotEmpty());
    ?>
    <?php if ($socials !== [] || $listeningLinks->isNotEmpty()): ?>
      <div class="footer-links">
        <?php snippet('listening-links', ['listeningLinks' => $listeningLinks]) ?>
        <?php if ($socials !== []): ?>
          <ul class="socials" aria-label="Socials">
            <?php foreach ($socials as $label => $url): ?>
              <li><a href="<?= $url->esc('attr') ?>" rel="me"><?= $label ?></a></li>
            <?php endforeach ?>
          </ul>
        <?php endif ?>
      </div>
    <?php endif ?>

    <div class="footer-meta">
      <?php $lastEdited = $site->modified('Y-m-d') ?>
      <p>Last edited <time datetime="<?= esc($lastEdited, 'attr') ?>"><?= esc(str_replace('-', '.', $lastEdited)) ?></time></p>
      <p class="legal">
        <?php foreach (pages('links') as $item): ?>
          <a href="<?= esc($item->url(), 'attr') ?>"<?= $item->isActive() ? ' aria-current="page"' : '' ?>>Other Links</a>
        <?php endforeach ?>
      </p>
    </div>
  </footer>

  <?= js('assets/js/external-links.js') ?>
  <?php if (!option('hyperkavkaz.preview')): ?>
    <?php snippet('matomo') ?>
  <?php endif ?>
</body>
</html>
