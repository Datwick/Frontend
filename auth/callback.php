<?php
use Jumbojett\OpenIDConnectClient;

require __DIR__ . '/session.php';
header('Referrer-Policy: no-referrer');

function storeCallback(string $result): void
{
    $dataDir = '/var/lib/lernzeit';
    $maxFiles = 1000;

    // Record diagnostic information without storing authentication credentials.
    $entry = [
        'time' => gmdate('c'),
        'method' => $_SERVER['REQUEST_METHOD'] ?? '',
        'uri' => '/auth/callback.php',
        'has_code' => isset($_GET['code']),
        'has_state' => isset($_GET['state']),
        'has_error' => isset($_GET['error']),
        'result' => $result,
    ];

    try {
        $json = json_encode($entry, JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
        $existing = glob($dataDir . '/callback-*.json', GLOB_NOSORT);
        if ($existing !== false && count($existing) < $maxFiles) {
            $file = sprintf('%s/callback-%s-%s.json', $dataDir, gmdate('Ymd-His'), bin2hex(random_bytes(4)));
            if (@file_put_contents($file, $json, LOCK_EX) !== false) {
                return;
            }
        }
        error_log('callback.php: could not store diagnostic entry');
    } catch (Throwable $error) {
        error_log('callback.php: could not store diagnostic entry');
    }
}

function loginFailed(string $reason): never
{
    storeCallback($reason);
    $_SESSION = ['loginError' => $reason];
    header('Location: /pages/login/login.php', true, 303);
    exit;
}

if (!$loginConfigured || $_SERVER['REQUEST_METHOD'] !== 'GET' || isset($_GET['error'])) {
    loginFailed('failed');
}

$startingLogin = $_GET === ['start' => '1'];
if (!$startingLogin && (!isset($_GET['code'], $_GET['state']) || !is_string($_GET['state'])
    || !hash_equals($_SESSION['openid_connect_state'] ?? '', $_GET['state']) || empty($_GET['state']))) {
    loginFailed('failed');
}

try {
    $autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
    require is_file($autoload) ? $autoload : dirname(__DIR__) . '/vendor/autoload.php';

    $issuer = "https://login.microsoftonline.com/$tenantId/v2.0";
    $oidc = new OpenIDConnectClient($issuer, $clientId, $clientSecret);
    $oidc->providerConfigParam([
        'authorization_endpoint' => "https://login.microsoftonline.com/$tenantId/oauth2/v2.0/authorize",
        'code_challenge_methods_supported' => ['S256'],
    ]);
    $oidc->setRedirectURL($redirectUri);
    $oidc->addScope(['profile']);
    $oidc->setCodeChallengeMethod('S256');
    $oidc->setTokenEndpointAuthMethodsSupported(['client_secret_post']);
    if ($startingLogin) {
        storeCallback('started');
    }
    if (!$oidc->authenticate()) {
        loginFailed('failed');
    }
    $claims = $oidc->getVerifiedClaims();
    $roles = $claims->roles ?? [];
    if (($claims->tid ?? '') !== $tenantId || ($claims->iss ?? '') !== $issuer
        || ($claims->aud ?? '') !== $clientId || empty($claims->oid)
        || !is_array($roles) || (!in_array('Student', $roles, true) && !in_array('Teacher', $roles, true))) {
        loginFailed('denied');
    }

    session_regenerate_id(true);
    $_SESSION = [
        'user' => ['id' => $claims->oid, 'name' => $claims->name ?? 'Schulkonto'],
        'expires' => min((int) $claims->exp, time() + 3600),
        'logoutToken' => bin2hex(random_bytes(32)),
    ];
    storeCallback('authenticated');
    header('Location: /index.php', true, 303);
    exit;
} catch (Throwable $error) {
    error_log('Microsoft sign-in failed: ' . get_class($error));
    loginFailed('failed');
}
