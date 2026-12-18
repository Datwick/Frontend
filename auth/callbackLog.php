<?php

function callbackEntry(string $result): array
{
    $maxBodyBytes = 65536;
    $rawBody = (string) file_get_contents('php://input', false, null, 0, $maxBodyBytes + 1);

    return [
        'time' => gmdate('c'),
        'method' => $_SERVER['REQUEST_METHOD'] ?? '',
        'uri' => $_SERVER['REQUEST_URI'] ?? '',
        'remote_addr' => $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '',
        'headers' => function_exists('getallheaders') ? getallheaders() : [],
        'get' => $_GET,
        'post' => $_POST,
        'body' => substr($rawBody, 0, $maxBodyBytes),
        'body_truncated' => strlen($rawBody) > $maxBodyBytes
            || (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $maxBodyBytes,
        'result' => $result,
    ];
}

function storeCallback(string $result): void
{
    $directory = '/var/lib/lernzeit';
    $maxFiles = 1000;
    $lock = null;
    $previousMask = umask(0077);
    try {
        $json = json_encode(callbackEntry($result), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) . "\n";

        // Serialize writes and rotation across Apache workers.
        $lock = @fopen($directory . '/.callback.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new RuntimeException('Cannot lock callback directory');
        }
        $time = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Ymd-His-u');
        $file = $directory . '/callback-' . $time . '-' . bin2hex(random_bytes(4)) . '.json';
        if (@file_put_contents($file . '.tmp', $json) !== strlen($json) || !@rename($file . '.tmp', $file)) {
            @unlink($file . '.tmp');
            throw new RuntimeException('Cannot write callback entry');
        }

        // Both existing and new filenames start with the UTC date and time.
        $files = glob($directory . '/callback-*.json');
        if ($files === false) {
            throw new RuntimeException('Cannot list callback entries');
        }
        foreach (array_slice($files, 0, -$maxFiles) as $oldest) {
            if (!@unlink($oldest)) {
                throw new RuntimeException('Cannot rotate callback entries');
            }
        }
    } catch (Throwable $error) {
        error_log('callback.php: ' . $error->getMessage());
    } finally {
        umask($previousMask);
        if (is_resource($lock)) {
            fclose($lock);
        }
    }
}
