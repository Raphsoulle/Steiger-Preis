<?php

require_once __DIR__ . '/../config/paths.php';

$filePath = ROUTE_FILE;

$existingContent = file_exists($filePath) ? file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

if (count($existingContent) >= 3) {
    unset($existingContent[2]);
}

$existingContent = array_values($existingContent);

file_put_contents($filePath, implode("\n", $existingContent) . "\n");
?>