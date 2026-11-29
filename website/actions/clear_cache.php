<?php

require_once __DIR__ . '/../config/action.php';

file_put_contents(LOGS_FILE, '', LOCK_EX);
emptyDirectory(DETECTIONS_DIR);
