<?php

require_once __DIR__ . '/../config/action.php';

// Empties every setting: the settings page then shows its placeholders.
file_put_contents(SETTINGS_FILE, EMPTY_SETTINGS, LOCK_EX);

echo 'Settings cleared.';
