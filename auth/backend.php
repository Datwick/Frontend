<?php

/**
 * Asks the backend who is signed in. The session belongs to the backend:
 * the browser sends its cookie to PHP, and PHP passes it on.
 *
 * @return array|null id, name, email and role of the user, or null if nobody is signed in.
 */
function currentUser(): ?array
{
    if(!isset($_COOKIE['lernzeit-session']))
    {
        return null;
    }

    $response = callBackend('GET', '/api/me');
    if($response['status'] !== 200 && $response['status'] !== 401)
    {
        error_log('Backend session check failed with status ' . $response['status']);
    }

    $user = $response['body'];
    if ($response['status'] !== 200 || !is_array($user) ||
        !in_array($user['role'] ?? null, ['Student', 'Teacher'], true)) {
        return null;
    }

    return $user;
}

/**
 * Calls the backend from the PHP server on behalf of the signed-in user.
 *
 * @param string $method HTTP method, e.g. GET.
 * @param string $path Path below BACKEND_URL, e.g. /api/me
 * @return array status (0 if the backend cannot be reached) and the decoded JSON body.
 */
function callBackend(string $method, string $path): array
{
    $curl = curl_init(rtrim(getenv('BACKEND_URL') ?: '', '/') . $path);
    curl_setopt_array($curl, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['ACCEPT: application/json', 'Cookie: '.($_SERVER['HTTP_COOKIE'] ?? '')],
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 10,]);
    $body = curl_exec($curl);

    return['status' => $body === false ? 0 : curl_getinfo($curl, CURLINFO_HTTP_CODE),
        'body' => is_string($body) ? json_decode($body, true) : null,
        ];
}

