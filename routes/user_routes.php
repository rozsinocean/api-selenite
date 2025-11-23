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
            echo json_encode($userController->putUserData($input));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/users/(\d+)$#", $requestUri, $matches)) {
    $userId = (int)$matches[1];
    switch ($requestMethod) {
        case "GET":
            echo json_encode($userController->getUserById(['user_id' => $userId]));
            break;
        case "PUT":
            echo json_encode($userController->putUserData(array_merge($input, ['user_id' => $userId])));
            break;
        case "DELETE":
            echo json_encode($userController->deleteUserById($userId));
            break;
        default:
            sendResponse405();
            break;
    }
}