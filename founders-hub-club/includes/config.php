<?php
$configPath = __DIR__ . '/config.local.php';
if (!file_exists($configPath)) {
    throw new RuntimeException('Missing config.local.php. Copy config.local.example.php and fill in your values.');
}
return require $configPath;
