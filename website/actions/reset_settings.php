<?php

require_once __DIR__ . '/../config/paths.php';

// Empties every setting: the settings page then shows its placeholders.
file_put_contents(SETTINGS_FILE, EMPTY_SETTINGS);

echo "Settings cleared.";
