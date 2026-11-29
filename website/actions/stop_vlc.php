<?php

require_once __DIR__ . '/../config/paths.php';

$settings = readSettings();

$VLC_PATH = requireSetting($settings[9], 'VLC Path');

$escapedVLCPath = str_replace('\\', '\\\\', $VLC_PATH);

$commandFind = "wmic process where \"ExecutablePath='$escapedVLCPath'\" get ProcessId";

exec($commandFind, $output, $return_var);

if ($return_var === 0 && count($output) > 1) {
    array_shift($output);

    foreach ($output as $pid) {
        $pid = trim($pid);
        if (!empty($pid)) {
            $commandKill = "taskkill /F /PID $pid";
            exec($commandKill, $killOutput, $killReturnVar);
        }
    }
}

?>
