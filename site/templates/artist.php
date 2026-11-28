<?php snippet('layout', slots: true) ?>
  <article class="column">
    <?php snippet('page-head') ?>

    <?php if ($page->cover()->toFile()): ?>
      <div class="portrait"><?php snippet('cover') ?></div>
    <?php endif ?>

    <section class="section" aria-labelledby="discography">
      <h2 class="section-title" id="discography">Discography</h2>
      <?php if (($releases = $page->releases())->isEmpty()): ?>
        <p>No releases yet.</p>
      <?php else: ?>
        <table class="discography" aria-labelledby="discography">
          <thead>
            <tr><th scope="col">Release</th><th scope="col">Tracklist</th></tr>
          </thead>
          <tbody>
            <?php foreach ($releases as $release): ?>
              <tr>
                <th scope="row">
                  <a href="<?= esc($release->url(), 'attr') ?>"><?php snippet('title-text', ['item' => $release]) ?></a>
                  <small><?= implode(', ', array_filter([
                    $release->release()->isNotEmpty() ? $release->release()->toDate('Y') : null,
                    (string)$release->format()->esc(),
                  ])) ?></small>
                </th>
                <td>
                  <?php if (($tracks = $release->tracklist()->toStructure())->isEmpty()): ?>
                    Tracklist unavailable.
                  <?php else: ?>
                    <table class="artist-tracks" aria-label="<?= esc('Tracklist for ' . $release->title(), 'attr') ?>">
                      <thead>
                        <tr><th scope="col">No.</th><th scope="col">Title</th><th scope="col">Length</th></tr>
                      </thead>
                      <tbody>
                        <?php $number = 1 ?>
                        <?php foreach ($tracks as $track): ?>
                          <tr>
                            <td><?= $number++ ?></td>
                            <td><?= $track->title()->esc() ?></td>
                            <td class="track-duration"><?= $track->length()->esc() ?></td>
                          </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  <?php endif ?>
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      <?php endif ?>
    </section>

    <?php if (($links = $page->links()->toStructure())->isNotEmpty()): ?>
      <section class="section" aria-labelledby="artist-links">
        <h2 class="section-title" id="artist-links">Links</h2>
        <ul class="pill-list">
          <?php foreach ($links as $item): ?>
            <li><a href="<?= $item->link()->esc('attr') ?>"><?= $item->label()->esc() ?></a></li>
          <?php endforeach ?>
        </ul>
      </section>
    <?php endif ?>

  </article>

  <?php snippet('back-to-list', ['label' => 'Back to all artists']) ?>
<?php endsnippet() ?>
