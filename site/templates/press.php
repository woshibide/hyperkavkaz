<?php snippet('layout', slots: true) ?>
  <div class="column contact-page">
    <?php snippet('page-head') ?>

    <?php if (V::email($page->email()->value())): ?>
      <p class="contact-email"><?= Html::email($page->email()->value()) ?></p>
    <?php endif ?>

    <?php if ($page->text()->isNotEmpty()): ?>
      <div class="prose markdown-copy"><?= $page->text()->markdown(['safe' => true, 'breaks' => false]) ?></div>
    <?php endif ?>

    <section class="section" aria-labelledby="press-coverage">
      <h2 class="section-title" id="press-coverage">Coverage</h2>
      <?php if ($coverage->isEmpty()): ?>
        <p>No coverage yet.</p>
      <?php else: ?>
        <table aria-labelledby="press-coverage">
          <thead>
            <tr><th scope="col">Date</th><th scope="col">Article</th></tr>
          </thead>
          <tbody>
            <?php foreach ($coverage as $post): ?>
              <tr>
                <td><?php snippet('date', ['date' => $post->date()]) ?></td>
                <td><a href="<?= esc($post->url(), 'attr') ?>"><?php snippet('title-text', ['item' => $post]) ?></a></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      <?php endif ?>
    </section>

    <section class="section" aria-labelledby="press-kit">
      <h2 class="section-title" id="press-kit">Press kit</h2>
      <?php if (($downloads = $page->files()->sortBy('sort', 'asc', 'filename', 'asc'))->isEmpty()): ?>
        <p>No downloads yet.</p>
      <?php else: ?>
        <ul class="detail-list">
          <?php foreach ($downloads as $file): ?>
            <li>
              <a href="<?= esc($file->url(), 'attr') ?>" download>
                <span><?= esc($file->filename()) ?></span>
                <span class="detail-list-meta"><?= Str::upper($file->extension()) ?>, <?= $file->niceSize() ?></span>
              </a>
            </li>
          <?php endforeach ?>
        </ul>
      <?php endif ?>
    </section>
  </div>
<?php endsnippet() ?>
