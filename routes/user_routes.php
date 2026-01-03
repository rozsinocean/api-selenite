<?php

if ($endpoint === 'users') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($userController->getAllUsers(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'POST':
                echo json_encode($userController->putUserData($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'PUT':
                echo json_encode($userController->changeUserData($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($userController->getUserById(['user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'DELETE':
                echo json_encode($userController->deleteUserById($id), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    }
}