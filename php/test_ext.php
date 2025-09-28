<?php
echo "<pre>";
echo "Loaded php.ini: " . php_ini_loaded_file() . PHP_EOL;
echo "extension_dir: " . ini_get('extension_dir') . PHP_EOL;
echo "redis loaded?  " . (extension_loaded('redis') ? 'YES' : 'NO') . PHP_EOL;
