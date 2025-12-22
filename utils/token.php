<?php

const TOKEN_SECRET = 'selenite-secret';

function generateToken($payload, $secret, $expirySeconds = 604800) {
    $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload['exp'] = time() + $expirySeconds;
    $payloadEncoded = base64_encode(json_encode($payload));

    $signature = hash_hmac('sha256', "$header.$payloadEncoded", $secret, true);
    $signatureEncoded = base64_encode($signature);

    return "$header.$payloadEncoded.$signatureEncoded";
}

function verifyToken($token, $secret) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return false;

    [$header, $payload, $signature] = $parts;
    $expected = base64_encode(hash_hmac('sha256', "$header.$payload", $secret, true));

    if (!hash_equals($expected, $signature)) return false;

    $data = json_decode(base64_decode($payload), true);
    if (!$data || $data['exp'] < time()) return false;

    return $data;
}

function getAuthUser($secret) {
    $headers = getallheaders();

    if (empty($headers['Authorization'])) return false;
    if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) return false;

    $token = $matches[1];
    return verifyToken($token, $secret) ?: false;
}

function requireAuth() {
    $user = getAuthUser(TOKEN_SECRET);
    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid or missing token']);
        exit;
    }
    return $user;
}

function getUserIdFromToken() {
    $user = getAuthUser(TOKEN_SECRET);
    return $user;
}