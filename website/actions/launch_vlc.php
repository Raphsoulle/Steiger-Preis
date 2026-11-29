<?php

require_once __DIR__ . '/../config/action.php';

$VLC_PATH = requireSetting(readSettings()[9], 'VLC Path');
$camera = file(CAMERA_FILE, FILE_IGNORE_NEW_LINES);
$video = trim($camera[1] ?? '', " \t\r\n\"");

if ($video === '' || str_contains($video, '"') || str_starts_with($video, '-')) {
    fail(400, 'Choose a camera with a valid link first.');
}

$isWindowsPath = preg_match('#^[a-zA-Z]:[\\\\/]#', $video) === 1;

if ($isWindowsPath) {
    $vlcCommand = "\"$VLC_PATH\" \"$video\" --loop --no-audio";
} else {
    $vlcCommand = "\"$VLC_PATH\" \"$video\" :sout=#transcode{vcodec=theo,vb=800,acodec=vorb,ab=128,channels=2,samplerate=44100}:duplicate{dst=http{mux=ogg,dst=:81/},dst=display} :sout-keep";
}

launchDetached("start \"\" $vlcCommand");
