<?php
$redirectUri = getenv('REDIRECT_URI') ?: '';
$tenantId = strtolower(getenv('TENANT_ID') ?: '');
$clientId = getenv('CLIENT_ID') ?: '';
$clientSecret = getenv('CLIENT_SECRET') ?: '';
$guid = '/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/iD';
$localLogin = preg_match('~^http://localhost(:[0-9]+)?/callback\.php$~D', $redirectUri);
$loginConfigured = preg_match($guid, $tenantId) && preg_match($guid, $clientId)
    && $clientSecret !== '' && !str_starts_with($clientSecret, '<')
    && ($localLogin || preg_match('~^https://[a-z0-9.-]+(:[0-9]+)?/callback\.php$~iD', $redirectUri));

ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', '3600');
session_name('lernzeit');
session_set_cookie_params([
    'secure' => !$localLogin,
    'httponly' => true,
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
header('Cache-Control: no-store');
if (isset($_SESSION['user']) && ($_SESSION['lastSeen'] ?? 0) < time() - 15 * 60) {
    $_SESSION = [];
}
if (isset($_SESSION['user'])) {
    $_SESSION['lastSeen'] = time();
}
$user = $_SESSION['user'] ?? null;
