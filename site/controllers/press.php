<?php

use Kirby\Cms\Pages;

return function ($site) {
  $blog = $site->find('blog');

  return [
    'coverage' => $blog?->children()->listed()->filterBy('category', 'media')->sortBy('date', 'desc') ?? new Pages(),
  ];
};
