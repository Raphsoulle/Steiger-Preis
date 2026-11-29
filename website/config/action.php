<?php

// Included first by every script in actions/.
// These scripts can start programs, so only pages of this website, opened on this
// computer, are allowed to call them.

require_once __DIR__ . '/paths.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    fail(403, 'Only available from this computer.');
}

$host = $_SERVER['HTTP_HOST'] ?? '';
if (!preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/i', $host)) {
    fail(403, 'Unexpected host.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail(405, 'POST required.');
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && strcasecmp(preg_replace('#^https?://#i', '', $origin), $host) !== 0) {
    fail(403, 'Cross-site request refused.');
}
