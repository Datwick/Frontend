<?php
use Jumbojett\OpenIDConnectClient;

require __DIR__ . '/auth/session.php';
header('Referrer-Policy: no-referrer');

require __DIR__ . '/auth/callbackLog.php';
require __DIR__ . '/auth/backend.php';

// The OpenID client exits during redirects. Write one entry per request.
$callbackResult = 'failed';
register_shutdown_function(function () use (&$callbackResult) {
    storeCallback($callbackResult);
});

function loginFailed(string $reason): never
{
    global $callbackResult;
    $callbackResult = $reason;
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
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    require is_file($autoload) ? $autoload : __DIR__ . '/vendor/autoload.php';

    $issuer = "https://login.microsoftonline.com/$tenantId/v2.0";
    $oidc = new OpenIDConnectClient($issuer, $clientId, $clientSecret);
    $oidc->providerConfigParam([
        'authorization_endpoint' => "https://login.microsoftonline.com/$tenantId/oauth2/v2.0/authorize",
        'code_challenge_methods_supported' => ['S256'],
    ]);
    $oidc->setRedirectURL($redirectUri);
    $oidc->addScope(loginScopes());
    $oidc->setCodeChallengeMethod('S256');
    $oidc->setTokenEndpointAuthMethodsSupported(['client_secret_post']);
    if ($startingLogin) {
        $callbackResult = 'started';
    }
    if (!$oidc->authenticate()) {
        loginFailed('failed');
    }
    $claims = $oidc->getVerifiedClaims();
    if (($claims->tid ?? '') !== $tenantId || ($claims->iss ?? '') !== $issuer
        || ($claims->aud ?? '') !== $clientId || empty($claims->oid)) {
        loginFailed('denied');
    }

    $tokens = backendTokens((array) $oidc->getTokenResponse());
    $me = callBackend('GET', '/api/me', $tokens);
    if ($me['status'] === 403) {
        loginFailed('denied');
    }
    if ($me['status'] !== 200 || !in_array($me['body']['role'] ?? null, ['Student', 'Teacher'], true)) {
        error_log('Backend sign-in check failed with status ' . $me['status']);
        loginFailed('failed');
    }

    session_regenerate_id(true);
    $_SESSION = [
        'user' => ['id' => $claims->oid, 'name' => $claims->name ?? 'Schulkonto', 'role' => $me['body']['role']],
        ...$tokens,
        'lastSeen' => time(),
        'logoutToken' => bin2hex(random_bytes(32)),
    ];
    $callbackResult = 'authenticated';
    header('Location: /index.php', true, 303);
    exit;
} catch (Throwable $error) {
    error_log('Microsoft sign-in failed: ' . get_class($error));
    loginFailed('failed');
}
