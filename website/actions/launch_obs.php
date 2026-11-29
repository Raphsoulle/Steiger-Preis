<?php

require_once __DIR__ . '/../config/paths.php';

$settings = readSettings();

$OBS_PATH = requireSetting($settings[10], 'OBS Path');
exec("start \"\" \"$OBS_PATH\"");
