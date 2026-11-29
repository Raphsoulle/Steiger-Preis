<?php

require_once __DIR__ . '/../config/action.php';

$lines = [];
foreach (['value1', 'value2', 'value3', 'value4'] as $field) {
    $lines[] = singleLine($_POST[$field] ?? '');
}

file_put_contents(CAMERA_FILE, implode("\n", $lines), LOCK_EX);

// The notifications of the previous camera are no longer relevant.
resetNotifications();
