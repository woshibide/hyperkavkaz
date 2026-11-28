<?php
/**
 * The page title and optional supporting content, in normal document flow.
 * Every template starts with it, unless a page gets a design of its own.
 * Content passed in the default slot follows below the title, like the blog's category tabs:
 * snippet('page-head', slots: true) ... endsnippet()
 *
 * @var Kirby\Cms\Page $page
 */
?>
<header class="page-head">
  <h1<?= ($sectionTitle ?? false) ? ' class="section-title" id="' . esc($page->slug(), 'attr') . '"' : ' class="page-title"' ?>><?php snippet('title-text', ['item' => $page]) ?></h1>
  <?= $slot ?? '' ?>
</header>
