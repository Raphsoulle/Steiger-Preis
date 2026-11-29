<?php

require_once __DIR__ . '/../config/action.php';

$settings = readSettings();

$SOURCE = requireSetting($settings[2], 'Webcam source number');
$PYTHON_PATH = requireSetting($settings[8], 'Python Path');
$YOLO_PATH = rtrim(requireSetting($settings[11], 'YoloV5 Folder Path'), '/\\');

if (!ctype_digit($SOURCE)) {
    fail(400, 'The webcam source number must be a number.');
}
if (!is_file("$YOLO_PATH/detect.py")) {
    fail(400, 'detect.py was not found in the YoloV5 folder path.');
}

resetNotifications();

// --imgsz is "height width"; close to the 1280x720 webcam capture, in multiples of 32.
// --nosave: do not record the whole stream as a video, only the detected images are needed.
$yoloCommand = "\"$PYTHON_PATH\" \"$YOLO_PATH/detect.py\" --weights \"$YOLO_PATH/yolov5s.pt\" --source $SOURCE --save-txt --nosave --hide-labels --hide-conf --classes 2 5 7 --imgsz 736 1280";

// cmd /k keeps the window open, so that errors stay visible.
launchDetached("start \"Toram AI\" cmd /k \"$yoloCommand\"");
