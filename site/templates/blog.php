<?php snippet('layout', slots: true) ?>
  <div class="column" data-blog>
    <?php snippet('page-head', slots: true) ?>
      <nav class="tabs" aria-label="Categories" hidden>
        <ul>
          <li><a href="<?= $page->url() ?>" data-category="">All</a></li>
          <?php foreach (PostPage::CATEGORIES as $value => $label): ?>
            <li><a href="<?= esc($page->url(['query' => ['category' => $value]]), 'attr') ?>" data-category="<?= esc($value, 'attr') ?>"><?= esc($label) ?></a></li>
          <?php endforeach ?>
        </ul>
      </nav>
    <?php endsnippet() ?>

    <p class="empty" role="status"<?= $posts->isEmpty() ? '' : ' hidden' ?>>No posts yet.</p>
    <?php if ($posts->isNotEmpty()): ?>
      <table class="blog-table" aria-label="Blog posts">
        <thead>
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Title</th>
            <th scope="col">Category</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $post): ?>
            <tr data-post-category="<?= $post->category()->esc('attr') ?>">
              <td><?php snippet('date', ['date' => $post->date()]) ?></td>
              <td><a href="<?= esc($post->url(), 'attr') ?>"><?php snippet('title-text', ['item' => $post]) ?></a></td>
              <td><?= esc($post->categoryLabel() ?? '') ?></td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    <?php endif ?>
  </div>
  <?= js('assets/js/blog.js', ['type' => 'module']) ?>
<?php endsnippet() ?>
