
<?php

function getTagIcon($tag)
{
  $map = [
    "html" => "fa-brands fa-html5",
    "css" => "fa-brands fa-css3-alt",
    "php" => "fa-brands fa-php",
    "react" => "fa-brands fa-react",
    'js'   => 'fa-brands fa-square-js',
    'vue'  => 'fa-brands fa-vuejs',
    'git' => 'fa-brands fa-git',
  ];

  return $map[$tag] ?? "fa-solid fa-tag"; // fallback
}
