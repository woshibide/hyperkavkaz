<?php snippet('layout', slots: true) ?>
  <div class="column">
    <?php snippet('page-head') ?>
    <?php if ($products->isEmpty()): ?>
      <p class="empty">No products yet.</p>
    <?php else: ?>
      <div class="shop-table-scroll" role="region" aria-label="Shop catalogue" tabindex="0">
        <table aria-label="Products">
          <thead>
            <tr>
              <th scope="col">Image</th>
              <th scope="col">Title</th>
              <th scope="col">Artist</th>
              <th scope="col">Format</th>
              <th scope="col">Price</th>
              <th scope="col">Availability</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $product): ?>
              <tr>
                <td>
                  <?php if ($cover = $product->cover()->toFile()): ?>
                    <?php $thumb = $cover->crop(777, 777) ?>
                    <img src="<?= esc($thumb->url(), 'attr') ?>" width="777" height="777" alt="" loading="lazy">
                  <?php endif ?>
                </td>
                <td><a href="<?= esc($product->url(), 'attr') ?>"><?php snippet('title-text', ['item' => $product]) ?></a></td>
                <td><?= $product->artist()->toPage()?->title()->esc() ?></td>
                <td><?= $product->format()->esc() ?></td>
                <td class="price"><?= esc($product->formattedPrice() ?? '') ?></td>
                <td><?= esc($product->availabilityLabel()) ?></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    <?php endif ?>
  </div>
<?php endsnippet() ?>
