<?php
// Keep stored titles plain for metadata, sorting and accessible labels.
$parts = $work !== '' ? explode($work, $text, 2) : [$text];
echo esc($parts[0]);
if (isset($parts[1])) {
  echo '<cite>' . esc($work) . '</cite>' . esc($parts[1]);
}
