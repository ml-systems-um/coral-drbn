<?php
  spl_autoload_register(function ($className) {
    $path = BASE_DIR."../classes/{$className}.php";
    $path = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path);
    if (file_exists($path) && is_readable($path) && is_file($path)) {
      // Could probably safely use |require()| here, since |__autoload()| is only called when a class isn't loaded.
      require_once($path);
    }
  });
?>
