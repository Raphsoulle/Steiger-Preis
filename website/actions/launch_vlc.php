<?php

require_once __DIR__ . '/../config/paths.php';

$settings = readSettings();
$data = file(CAMERA_FILE, FILE_IGNORE_NEW_LINES);

$VLC_PATH = requireSetting($settings[9], 'VLC Path');

$video_url = $data[1];

function isWindowsPath($video_url) {
    return preg_match('/^[a-zA-Z]:\\\\/', $video_url) === 1;
}

if (isWindowsPath($video_url)) {
    $vlcCommand = "\"$VLC_PATH\" \"$video_url\" --loop --no-audio";
} else {
    $vlcCommand = "\"$VLC_PATH\" \"$video_url\" :sout=#transcode{vcodec=theo,vb=800,acodec=vorb,ab=128,channels=2,samplerate=44100}:duplicate{dst=http{mux=ogg,dst=:81/},dst=display} :sout-keep";
}

exec("start \"\" $vlcCommand");

?>
