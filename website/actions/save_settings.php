<?php

require_once __DIR__ . '/../config/paths.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $file = fopen(SETTINGS_FILE, "w");

    if ($file) {
        $lineCount = 0;

        foreach ($_POST as $key => $value) {
            if ($lineCount < 3) {
                fwrite($file, "$value\n");
            } else {
                if ($lineCount == 3) {
                    fwrite($file, "\n\n\n\n\n");
                }
                fwrite($file, "$value\n");
            }
            $lineCount++;
        }
        fclose($file);
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
