<?php

$logFile = '/var/lib/lernzeit/callback.log';
$maxBodyBytes = 65536;
$maxLogBytes = 10 * 1024 * 1024;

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

$line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";

clearstatcache();
$stored = false;
if (!file_exists($logFile) || filesize($logFile) < $maxLogBytes) {
    $stored = @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX) !== false;
}

http_response_code($stored ? 200 : 503);
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anmeldung | Lernzeit</title>
</head>
<body>
    <p><?= $stored ? 'Daten empfangen.' : 'Daten konnten nicht gespeichert werden.' ?></p>
    <p><a href="index.html">Zur Startseite</a></p>
</body>
</html>
