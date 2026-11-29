<?php

require_once __DIR__ . '/../config/action.php';

$VLC_PATH = str_replace('/', '\\', requireSetting(readSettings()[9], 'VLC Path'));

// Encoded so that no character of the path can be interpreted by cmd.
$script = "Get-Process | Where-Object { \$_.Path -eq '" . str_replace("'", "''", $VLC_PATH) . "' } | Stop-Process -Force";
$encoded = base64_encode(iconv('UTF-8', 'UTF-16LE', $script));

exec("powershell -NoProfile -NonInteractive -EncodedCommand $encoded");
