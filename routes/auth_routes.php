<?php

if ($endpoint === 'auth_login' && $requestMethod === 'POST') {
    echo json_encode($authController->login($input));
}

if ($endpoint === 'auth_register' && $requestMethod === 'POST') {
    echo json_encode($authController->register($input));
}

if ($endpoint === 'auth_verify' && $requestMethod === 'GET') {
    echo json_encode($authController->verify());
}