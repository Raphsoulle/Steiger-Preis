<?php

// Central place for every path used by the website.
// Runtime files and folders are created empty when they are missing.

define('WEBSITE_DIR', dirname(__DIR__));
define('PROJECT_DIR', dirname(WEBSITE_DIR));

define('DATA_DIR', WEBSITE_DIR . DIRECTORY_SEPARATOR . 'data');
define('SETTINGS_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'settings.txt');
define('CAMERA_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'camera.txt');
define('ROUTE_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'route.txt');
define('LOGS_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'logs.txt');

define('STORAGE_DIR', WEBSITE_DIR . DIRECTORY_SEPARATOR . 'storage');
define('PENDING_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'pending');
define('HISTORY_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'history');
define('ARCHIVE_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'archive');

define('DETECTIONS_DIR', implode(DIRECTORY_SEPARATOR, [PROJECT_DIR, 'ai', 'yolov5', 'runs', 'detect']));

// Number of lines in settings.txt (one setting per line).
define('SETTINGS_COUNT', 13);
define('EMPTY_SETTINGS', str_repeat("\n", SETTINGS_COUNT - 1));

foreach ([
    DATA_DIR,
    PENDING_DIR,
    HISTORY_DIR . DIRECTORY_SEPARATOR . 'accident',
    HISTORY_DIR . DIRECTORY_SEPARATOR . 'safe',
    ARCHIVE_DIR . DIRECTORY_SEPARATOR . 'accident',
    ARCHIVE_DIR . DIRECTORY_SEPARATOR . 'safe',
] as $directory) {
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }
}

foreach ([SETTINGS_FILE => EMPTY_SETTINGS, CAMERA_FILE => '', ROUTE_FILE => '', LOGS_FILE => ''] as $file => $content) {
    if (!is_file($file)) {
        file_put_contents($file, $content);
    }
}

// Returns the settings as an array, always at least SETTINGS_COUNT entries long.
function readSettings(): array {
    return array_pad(array_map('trim', file(SETTINGS_FILE, FILE_IGNORE_NEW_LINES)), SETTINGS_COUNT, '');
}

// Stops the script with an error when a required setting is still empty.
function requireSetting(string $value, string $label): string {
    if ($value === '') {
        http_response_code(400);
        exit("Missing setting: $label. Please fill it in on the settings page.");
    }
    return $value;
}
