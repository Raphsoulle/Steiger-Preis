<?php

require_once __DIR__ . '/../config/paths.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filePath = ROUTE_FILE;

    $existingContent = file_exists($filePath) ? file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

    $existingContent = array_pad($existingContent, 3, '');

    $value1 = $_POST['value1'] ?? null;
    $value2 = $_POST['value2'] ?? null;
    $value3 = $_POST['value3'] ?? null;

    if ($value1 !== null && $value1 !== '') {
        $existingContent[0] = trim($value1);
    }
    if ($value2 !== null && $value2 !== '') {
        $existingContent[1] = trim($value2);
    }
    if ($value3 !== null && $value3 !== '') {
        $existingContent[2] = trim($value3);
    }

    $existingContent = array_filter($existingContent, fn($line) => !empty(trim($line)));

    $existingContent = array_pad($existingContent, 3, '');

    file_put_contents($filePath, implode("\n", $existingContent) . "\n");
}
?>
