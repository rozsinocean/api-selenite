<?php

if ($requestUri == "/$api/") {
    switch ($requestMethod) {
        case "GET":
            echo "You are in the root!";
            break;
        default:
            sendResponse405();
            break;
    }
} elseif ($requestUri == "/$api/users") {
    switch ($requestMethod) {
        case "GET":
            echo json_encode($userController->getAllUsers());
            break;
        case "POST":
            $userController->putUserData($input);
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/users/(\d+)$#", $requestUri, $matches)) {
    $userId = (int)$matches[1];
    switch ($requestMethod) {
        case "GET":
            $userController->getUserById($userId);
            break;
        case "PUT":
            $userController->putUserData(array_merge($input, ['user_id' => $userId]));
            break;
        case "DELETE":
            $userController->deleteUserById($userId);
            break;
        default:
            sendResponse405();
            break;
    }
}

