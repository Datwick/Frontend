<?php
require __DIR__ . '/session.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$user || !is_string($_POST['token'] ?? null)
    || !hash_equals($_SESSION['logoutToken'], $_POST['token'])) {
    http_response_code(403);
    exit;
}
$_SESSION = [];
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
header('Location: /index.php', true, 303);
exit;
