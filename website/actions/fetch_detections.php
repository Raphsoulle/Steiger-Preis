<?php

require_once __DIR__ . '/../config/paths.php';


$expDirectory = DETECTIONS_DIR;
$logFilePath = LOGS_FILE;
$unprocessedDir = PENDING_DIR;

if (!is_dir($expDirectory)) {
    die("The $expDirectory does not exist.\n");
}
if (!is_file($logFilePath)) {
    die("The log file $logFilePath does not exist.\n");
}
if (!is_dir($unprocessedDir)) {
    mkdir($unprocessedDir, 0777, true);
}

$directories = glob($expDirectory . '/exp*', GLOB_ONLYDIR);
usort($directories, function ($a, $b) {
    return (int)filter_var($b, FILTER_SANITIZE_NUMBER_INT) - (int)filter_var($a, FILTER_SANITIZE_NUMBER_INT);
});

if (empty($directories)) {
    die("No exp files found in $expDirectory.\n");
}

$latestDirectory = $directories[0];

$logEntries = file($logFilePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$logEntries = array_map('trim', $logEntries);

$images = glob($latestDirectory . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
if (empty($images)) {
    die("[]");
}

$imagesByTimestamp = [];
foreach ($images as $image) {
    $imageName = basename($image);
    $imageTime = filemtime($image);

    if (!in_array($imageName, $logEntries)) {
        if (!isset($imagesByTimestamp[$imageTime])) {
            $imagesByTimestamp[$imageTime] = [];
        }
        $imagesByTimestamp[$imageTime][] = $image;
    }
}

foreach ($imagesByTimestamp as $timestamp => $images) {
    foreach ($images as $index => $image) {
        $imageName = basename($image);

        if ($index === 0) {
            $destination = $unprocessedDir . DIRECTORY_SEPARATOR . $imageName;
            if (copy($image, $destination)) {
                file_put_contents($logFilePath, $imageName . PHP_EOL, FILE_APPEND);
            }
        } else {
            file_put_contents($logFilePath, $imageName . PHP_EOL, FILE_APPEND);
        }
    }
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!is_dir($unprocessedDir)) {
    die('The pending folder does not exist.');
}

$images = glob($unprocessedDir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);

$imageList = [];
foreach ($images as $image) {
    $imageList[] = basename($image);
}

echo json_encode($imageList);
?>