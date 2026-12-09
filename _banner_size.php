<?php
$files = [
  'img/web_banner_1024.png',
  'img/mobile_banner_480.png',
  'img/AGRA-Website-Banner-new-9-9-26.jpeg',
  'img/Mobile-banner.jpg',
];
foreach ($files as $f) {
  $s = @getimagesize($f);
  if ($s) {
    echo $f . ' ' . $s[0] . 'x' . $s[1] . PHP_EOL;
  } else {
    echo $f . " MISSING\n";
  }
}
