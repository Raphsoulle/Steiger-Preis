<?php

// Returns the settings as an array, always at least SETTINGS_COUNT entries long.
// Surrounding quotes are removed: Windows adds them with "Copy as path".
function readSettings(): array {
    $lines = array_map(fn($line) => trim($line, " \t\r\n\""), file(SETTINGS_FILE, FILE_IGNORE_NEW_LINES));
    return array_pad($lines, SETTINGS_COUNT, '');
}

// Stops the script with an error message.
function fail(int $status, string $message): void {
    http_response_code($status);
    exit($message);
}

// Returns a setting that is used in a command line, or stops when it is unusable.
function requireSetting(string $value, string $label): string {
    if ($value === '') {
        fail(400, "Missing setting: $label. Please fill it in on the settings page.");
    }
    if (preg_match('/["\x00-\x1f]/', $value)) {
        fail(400, "Invalid setting: $label.");
    }
    return $value;
}

// Makes a value safe to store on one line of a data file.
function singleLine($value): string {
    return is_string($value) ? trim(preg_replace('/[\r\n]+/', ' ', $value)) : '';
}

// Starts a program without waiting for it to end.
function launchDetached(string $command): void {
    pclose(popen($command, 'r'));
}

// Opens a folder in the Windows file explorer.
function openFolder(string $folder): void {
    launchDetached('start "" "' . str_replace('/', '\\', $folder) . '"');
}

function emptyDirectory(string $directory): void {
    if (!is_dir($directory)) {
        return;
    }
    foreach (array_diff(scandir($directory), ['.', '..']) as $entry) {
        $path = $directory . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($path)) {
            emptyDirectory($path);
            @rmdir($path);
        } else {
            @unlink($path);
        }
    }
}

// Clears the pending images and the history of the current session.
function resetNotifications(): void {
    emptyDirectory(PENDING_DIR);
    emptyDirectory(HISTORY_DIR . DIRECTORY_SEPARATOR . 'accident');
    emptyDirectory(HISTORY_DIR . DIRECTORY_SEPARATOR . 'safe');
}

// Updates lines of route.txt: 0 = camera, 1 = ambulance departure, 2 = hospital.
// The lock prevents simultaneous requests from overwriting each other.
function updateRoute(array $changes): void {
    $file = fopen(ROUTE_FILE, 'c+');
    flock($file, LOCK_EX);
    $lines = array_slice(array_pad(explode("\n", stream_get_contents($file)), 3, ''), 0, 3);
    foreach ($changes as $index => $value) {
        $lines[$index] = $value;
    }
    ftruncate($file, 0);
    rewind($file);
    fwrite($file, implode("\n", $lines) . "\n");
    fclose($file);
}

// Moves the reviewed image to the history and keeps a copy in the archive.
function reviewImage(string $category): void {
    $name = basename(singleLine($_POST['image'] ?? ''));
    $source = PENDING_DIR . DIRECTORY_SEPARATOR . $name;
    if ($name === '' || !is_file($source)) {
        fail(404, 'Image not found.');
    }
    $end = DIRECTORY_SEPARATOR . $category . DIRECTORY_SEPARATOR . $name;
    if (!copy($source, ARCHIVE_DIR . $end) || !rename($source, HISTORY_DIR . $end)) {
        fail(500, 'The image could not be saved.');
    }
}
