<?php

require_once __DIR__ . '/../config/action.php';

// Line number in settings.txt => form field (PHP replaces spaces with underscores).
// Lines 3 to 7 are reserved (former OBS WebSocket settings).
$fields = [
    0 => 'Hospital_search_radius',
    1 => 'Itinerary_color',
    2 => 'Webcam_source_number',
    8 => 'Python_Path',
    9 => 'VLC_Path',
    10 => 'OBS_Path',
    11 => 'YoloV5_Folder_Path',
    12 => 'TomTom_API_Key',
];

$settings = readSettings();
foreach ($fields as $line => $field) {
    if (isset($_POST[$field])) {
        $settings[$line] = singleLine($_POST[$field]);
    }
}

file_put_contents(SETTINGS_FILE, implode("\n", $settings) . "\n", LOCK_EX);
