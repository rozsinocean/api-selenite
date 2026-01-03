<?php

if ($endpoint === 'auth_login' && $requestMethod === 'POST') {
    echo json_encode($authController->login($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
}

if ($endpoint === 'auth_register' && $requestMethod === 'POST') {
    echo json_encode($authController->register($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
}

if ($endpoint === 'auth_verify' && $requestMethod === 'GET') {
    echo json_encode($authController->verify(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
}