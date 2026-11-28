<?php snippet('layout', slots: true) ?>
  <div class="column">
    <?php snippet('page-head', ['sectionTitle' => true]) ?>

    <?php if ($artists->isEmpty()): ?>
      <p class="empty">No artists yet.</p>
    <?php else: ?>
      <nav class="letter-index" aria-label="Artists by initial">
        <?php foreach ($letters as $letter): ?>
          <?php $label = $letter === 'other' ? '#' : strtoupper($letter) ?>
          <?php if (isset($firstByLetter[$letter])): ?>
            <a href="#letter-<?= $letter ?>"><?= $label ?></a>
          <?php else: ?>
            <span aria-hidden="true"><?= $label ?></span>
          <?php endif ?>
        <?php endforeach ?>
      </nav>
      <ul class="detail-list artist-directory">
        <?php foreach ($artists as $artist): ?>
          <li>
            <a href="<?= esc($artist->url(), 'attr') ?>"<?php if (isset($letterByArtist[$artist->id()])): ?> id="letter-<?= $letterByArtist[$artist->id()] ?>"<?php endif ?>>
              <h2 class="artist-name"><?= $artist->title()->esc() ?></h2>
            </a>
          </li>
        <?php endforeach ?>
      </ul>
    <?php endif ?>
  </div>
<?php endsnippet() ?>
