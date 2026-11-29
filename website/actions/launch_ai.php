<?php

require_once __DIR__ . '/../config/paths.php';

include __DIR__ . '/reset_notifications.php';

$config = readSettings();

$SOURCE = requireSetting($config[2], 'Webcam source number');
$PYTHON_PATH = requireSetting($config[8], 'Python Path');
$YOLO_PATH = requireSetting($config[11], 'YoloV5 Folder Path');

$yoloCommand = "\"$PYTHON_PATH\" \"$YOLO_PATH/detect.py\" --weights \"$YOLO_PATH/yolov5s.pt\" --source $SOURCE --save-txt --hide-labels --hide-conf --class 2 5 7 --imgsz 1920 1080";

exec("start cmd /k \"$yoloCommand && pause\"");
