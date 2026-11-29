<?php

require_once __DIR__ . '/../config/paths.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value1 = $_POST['value1'] ?? '';
    $value2 = $_POST['value2'] ?? '';
    $value3 = $_POST['value3'] ?? '';
    $value4 = $_POST['value4'] ?? '';

    $content = "$value1\n$value2\n$value3\n$value4";

    file_put_contents(CAMERA_FILE, $content);
}
?>