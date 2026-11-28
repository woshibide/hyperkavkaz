<?php
$title = $item->title()->value();
$work = $item->isAlbum()->toBool() ? $title : $item->citedWork()->value();
snippet('work-title', ['text' => $title, 'work' => (string)$work]);
