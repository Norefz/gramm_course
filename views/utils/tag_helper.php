
<?php

function getTagIcon($tag)
{
  $map = [
    "html" => "fa-brands fa-html5",
    "css" => "fa-brands fa-css3-alt",
    "js" => "fa-brands fa-js",
    "php" => "fa-brands fa-php",
    "react" => "fa-brands fa-react",
    "vue" => "fa-brands fa-vuejs",
  ];

  return $map[$tag] ?? "fa-solid fa-tag"; // fallback
}
