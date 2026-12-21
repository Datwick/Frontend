<?php
require __DIR__ . '/session.php';
http_response_code($user ? 204 : 401);
