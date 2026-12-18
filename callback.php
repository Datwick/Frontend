<?php

$dataDir = '/var/lib/lernzeit';
$maxBodyBytes = 65536;
$maxFiles = 1000;

$rawBody = file_get_contents('php://input', false, null, 0, $maxBodyBytes + 1);
if ($rawBody === false) {
    $rawBody = '';
}

$entry = [
    'time' => gmdate('c'),
    'method' => $_SERVER['REQUEST_METHOD'] ?? '',
    'uri' => $_SERVER['REQUEST_URI'] ?? '',
    'remote_addr' => $_SERVER['HTTP_X_REAL_IP'] ?? ($_SERVER['REMOTE_ADDR'] ?? ''),
    'headers' => function_exists('getallheaders') ? getallheaders() : [],
    'get' => $_GET,
    'post' => $_POST,
    'body' => substr($rawBody, 0, $maxBodyBytes),
    'body_truncated' => strlen($rawBody) > $maxBodyBytes,
];

$json = json_encode($entry, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";

$stored = false;
$existing = glob($dataDir . '/callback-*.json', GLOB_NOSORT);
if ($existing !== false && count($existing) < $maxFiles) {
    $file = sprintf('%s/callback-%s-%s.json', $dataDir, gmdate('Ymd-His'), bin2hex(random_bytes(4)));
    $stored = @file_put_contents($file, $json, LOCK_EX) !== false;
}

if (!$stored) {
    error_log('callback.php: could not store request in ' . $dataDir);
}

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('Location: /', true, 303);
