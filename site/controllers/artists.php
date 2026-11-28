<?php

return function ($page) {
  $artists = $page->children()->listed();
  $firstByLetter = [];
  foreach ($artists as $artist) {
    $initial = Str::lower(Str::substr(trim($artist->title()->value()), 0, 1));
    $letter = preg_match('/^[a-z]$/', $initial) ? $initial : 'other';
    $firstByLetter[$letter] ??= $artist->id();
  }

  return [
    'artists' => $artists,
    'letters' => isset($firstByLetter['other']) ? [...range('a', 'z'), 'other'] : range('a', 'z'),
    'firstByLetter' => $firstByLetter,
    'letterByArtist' => array_flip($firstByLetter),
  ];
};
