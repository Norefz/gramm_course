<?php

spl_autoload_register(function ($className) {

  $paths = [
    __DIR__ . "/config/",
    __DIR__ . "/models/",
    __DIR__ . "/controllers/",
    __DIR__ . "/views/",
  ];

  foreach ($paths as $path) {
    $file = $path . $className . ".php";
    if (file_exists($file)) {
      require_once $file;
      return;
    }
  }

  echo "Class $className tidak ditemukan di autoload.<br>";
});
