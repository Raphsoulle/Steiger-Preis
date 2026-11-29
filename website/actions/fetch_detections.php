<?php

require_once __DIR__ . '/../config/action.php';

header('Content-Type: application/json');

// Most recently active run: the one whose classifier folder changed last.
$folders = glob(DETECTIONS_DIR . '/exp*/rcnn', GLOB_ONLYDIR);
usort($folders, fn($a, $b) => filemtime($b) <=> filemtime($a));

if ($folders) {
    $known = array_flip(file(LOGS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
    $usedSeconds = [];
    $newEntries = '';

    foreach (glob($folders[0] . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE) as $image) {
        $name = basename($image);
        if (isset($known[$name])) {
            continue;
        }

        $time = filemtime($image);
        if ($time >= time()) {
            continue; // may still be being written: handled by the next request
        }

        // Only the first image of each second is shown, the others are duplicates.
        if (!isset($usedSeconds[$time]) && !copy($image, PENDING_DIR . DIRECTORY_SEPARATOR . $name)) {
            continue;
        }
        $usedSeconds[$time] = true;
        $newEntries .= $name . "\n";
    }

    if ($newEntries !== '') {
        file_put_contents(LOGS_FILE, $newEntries, FILE_APPEND | LOCK_EX);
    }
}

// Oldest first.
$pending = glob(PENDING_DIR . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
usort($pending, fn($a, $b) => filemtime($a) <=> filemtime($b));

echo json_encode(array_map('basename', $pending));
