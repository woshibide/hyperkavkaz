<?php
$artist = $page->artist()->toPage();
$details = array_filter([
  'Format' => $page->format()->value(),
  'Catalogue number' => $page->catalogue()->value(),
  'Price' => $page->formattedPrice(),
  'Availability' => $page->availabilityLabel(),
], fn ($value) => $value !== null && $value !== '');
?>
<?php snippet('layout', slots: true) ?>
  <article class="column">
    <?php snippet('page-head') ?>

    <?php if ($page->cover()->toFile()): ?>
      <div class="product-cover"><?php snippet('cover') ?></div>
    <?php endif ?>

    <?php if ($page->text()->isNotEmpty()): ?>
      <div class="prose markdown-copy section"><?= $page->text()->markdown(['safe' => true, 'breaks' => false]) ?></div>
    <?php endif ?>

    <table class="product-details section" aria-label="Product details">
      <tbody>
        <?php if ($artist): ?>
          <tr><th scope="row">Artist</th><td><a href="<?= esc($artist->url(), 'attr') ?>"><?= $artist->title()->esc() ?></a></td></tr>
        <?php endif ?>
        <?php foreach ($details as $label => $value): ?>
          <tr>
            <th scope="row"><?= esc($label) ?></th>
            <td<?= $label === 'Price' ? ' class="price"' : '' ?>><?= esc($value) ?></td>
          </tr>
        <?php endforeach ?>
        <?php if ($page->release()->isNotEmpty()): ?>
          <tr><th scope="row">Release date</th><td><?php snippet('date', ['date' => $page->release()]) ?></td></tr>
        <?php endif ?>
        <?php if (($tracks = $page->tracklist()->toStructure())->isNotEmpty()): ?>
          <tr>
            <th scope="row">Tracklist</th>
            <td>
              <table aria-label="Tracks and running time">
                <thead>
                  <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Title</th>
                    <th scope="col">Length</th>
                  </tr>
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
                <?php if ($total = $page->runningTime()): ?>
                  <tfoot>
                    <tr><th scope="row" colspan="2">Total</th><td class="track-duration"><?= esc($total) ?></td></tr>
                  </tfoot>
                <?php endif ?>
              </table>
            </td>
          </tr>
        <?php endif ?>
      </tbody>
    </table>

    <?php if ($page->isSoldOut()): ?>
      <p>Represses and new releases are announced in the <a href="#newsletter">newsletter</a>.</p>
    <?php elseif ($page->link()->isNotEmpty()): ?>
      <?php $query = parse_url($page->link()->value(), PHP_URL_QUERY) ?>
      <form class="purchase" action="<?= $page->link()->esc('attr') ?>" method="get" target="_blank" rel="noopener">
        <?php // GET forms replace the destination query. Keep any parameters from the shop URL. ?>
        <?php foreach (array_filter(explode('&', $query ?? ''), 'strlen') as $parameter): ?>
          <?php [$key, $value] = array_pad(explode('=', $parameter, 2), 2, '') ?>
          <input type="hidden" name="<?= esc(urldecode($key), 'attr') ?>" value="<?= esc(urldecode($value), 'attr') ?>">
        <?php endforeach ?>
        <button type="submit"><?= $page->availability()->value() === 'preorder' ? 'Pre-order' : 'Buy' ?></button>
      </form>
    <?php endif ?>
  </article>

  <?php snippet('back-to-list', ['label' => 'Back to All products']) ?>
<?php endsnippet() ?>
