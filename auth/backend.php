<?php

use Jumbojett\OpenIDConnectClient;

/**
 * Returns the scopes the sign-in requests besides openid.
 * offline_access returns a refresh token, so the tokens can be renewed without a new sign-in.
 * Without API_SCOPE, User.Read returns a Microsoft Graph token, so the backend can read the user's position.
 *
 * @return array The scopes.
 */
function loginScopes(): array
{
    $apiScope = getenv('API_SCOPE') ?: '';
    return ['profile', 'offline_access', $apiScope !== '' ? $apiScope : 'User.Read'];
}

/**
 * Picks the tokens for backend calls from a token response of Microsoft.
 *
 * @param array $response Token response with id_token, access_token, refresh_token and expires_in.
 * @return array backendToken, graphToken, refreshToken and tokenExpires, the time when the first of them expires.
 */
function backendTokens(array $response): array
{
    $apiScope = getenv('API_SCOPE') ?: '';
    $idToken = (string) ($response['id_token'] ?? '');
    $idTokenPayload = json_decode((string) base64_decode(strtr(explode('.', $idToken)[1] ?? '', '-_', '+/')), true);

    return [
        'backendToken' => $apiScope !== '' ? ($response['access_token'] ?? null) : $idToken,
        'graphToken' => $apiScope !== '' ? null : ($response['access_token'] ?? null),
        'refreshToken' => $response['refresh_token'] ?? null,
        'tokenExpires' => min((int) ($idTokenPayload['exp'] ?? 0), time() + (int) ($response['expires_in'] ?? 0)),
    ];
}

/**
 * Renews the tokens with the refresh token.
 *
 * @param array $tokens The tokens, e.g. the session. Updated when Microsoft issues new tokens.
 * @return bool True if Microsoft issued new tokens.
 */
function refreshTokens(array &$tokens): bool
{
    if (empty($tokens['refreshToken'])) {
        return false;
    }

    $autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
    require_once is_file($autoload) ? $autoload : dirname(__DIR__) . '/vendor/autoload.php';

    $tenantId = strtolower(getenv('TENANT_ID') ?: '');
    $oidc = new OpenIDConnectClient("https://login.microsoftonline.com/$tenantId/v2.0",
        getenv('CLIENT_ID') ?: '', getenv('CLIENT_SECRET') ?: '');
    $oidc->providerConfigParam([
        'token_endpoint' => "https://login.microsoftonline.com/$tenantId/oauth2/v2.0/token",
        'token_endpoint_auth_methods_supported' => ['client_secret_post'],
    ]);
    $oidc->setTokenEndpointAuthMethodsSupported(['client_secret_post']);
    $oidc->addScope(['openid', ...loginScopes()]);
    try {
        $response = (array) $oidc->refreshToken($tokens['refreshToken']);
    } catch (Throwable $error) {
        error_log('Token refresh failed: ' . get_class($error));
        return false;
    }
    if (empty($response['access_token']) || empty($response['id_token'])) {
        error_log('Token refresh failed: ' . (is_string($response['error'] ?? null) ? $response['error'] : 'no tokens'));
        return false;
    }

    $tokens = array_replace($tokens, backendTokens($response + ['refresh_token' => $tokens['refreshToken']]));
    return true;
}

/**
 * Calls the backend from the PHP server on behalf of the signed-in user.
 * Renews the tokens first if they expire within a minute.
 * Sends the backend token as bearer token and, while no API scope is configured,
 * the Microsoft Graph token in X-Graph-Token, so the backend can read the user's position.
 *
 * @param string $method HTTP method, e.g. GET.
 * @param string $path Path below BACKEND_URL, e.g. /api/me.
 * @param array $tokens The tokens, e.g. the session. Updated when they are renewed.
 * @return array status (0 if the backend cannot be reached, 401 if the tokens cannot be renewed)
 *               and the decoded JSON body.
 */
function callBackend(string $method, string $path, array &$tokens): array
{
    if (($tokens['tokenExpires'] ?? 0) <= time() + 60 && !refreshTokens($tokens)) {
        return ['status' => 401, 'body' => null];
    }

    $headers = ['Accept: application/json', 'Authorization: Bearer ' . ($tokens['backendToken'] ?? '')];
    if (!empty($tokens['graphToken'])) {
        $headers[] = 'X-Graph-Token: ' . $tokens['graphToken'];
    }

    $curl = curl_init(rtrim(getenv('BACKEND_URL') ?: '', '/') . $path);
    curl_setopt_array($curl, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 10,
    ]);
    $body = curl_exec($curl);

    return [
        'status' => $body === false ? 0 : curl_getinfo($curl, CURLINFO_RESPONSE_CODE),
        'body' => is_string($body) ? json_decode($body, true) : null,
    ];
}
