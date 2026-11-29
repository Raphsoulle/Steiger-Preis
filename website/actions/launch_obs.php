<?php

require_once __DIR__ . '/../config/action.php';

$OBS_PATH = requireSetting(readSettings()[10], 'OBS Path');

// OBS must be started from its own folder to find its files.
$folder = is_file($OBS_PATH) && strcasecmp(pathinfo($OBS_PATH, PATHINFO_EXTENSION), 'exe') === 0
    ? ' /D "' . dirname($OBS_PATH) . '"'
    : '';

launchDetached("start \"\"$folder \"$OBS_PATH\"");
