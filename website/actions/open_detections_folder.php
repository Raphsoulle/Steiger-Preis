<?php

require_once __DIR__ . '/../config/paths.php';

$folderPath = str_replace('/', '\\', DETECTIONS_DIR);
exec("start \"\" \"$folderPath\"");
