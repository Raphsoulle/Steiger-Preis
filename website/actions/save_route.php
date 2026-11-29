<?php

require_once __DIR__ . '/../config/action.php';

$changes = [];
foreach (['value1', 'value2', 'value3'] as $index => $field) {
    $value = singleLine($_POST[$field] ?? '');
    if ($value !== '') {
        $changes[$index] = $value;
    }
}
if (isset($_POST['clear_hospital'])) {
    $changes[2] = '';
}

updateRoute($changes);
