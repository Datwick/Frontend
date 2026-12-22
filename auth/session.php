<?php
require_once __DIR__ . '/backend.php';

header('Cache-Control: no-store');
$user = currentUser();