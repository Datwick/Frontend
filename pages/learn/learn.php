<?php
require __DIR__ . '/../../auth/session.php';

if (!$user) {
    header('Location: /pages/login/login.php');
    exit;
}

$destination = $user['role'] === 'Student' ? '/index.php#topicsTitle' : '/index.php';
header('Location: ' . $destination);
exit;
