<?php

if ($endpoint === 'users') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($userController->getAllUsers());
                break;
            case 'POST':
                echo json_encode($userController->putUserData($input));
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($userController->getUserById(['user_id' => $id]));
                break;
            case 'PUT':
                echo json_encode($userController->putUserData(array_merge($input, ['user_id' => $id])));
                break;
            case 'DELETE':
                echo json_encode($userController->deleteUserById($id));
                break;
            default:
                sendResponse405();
                break;
        }
    }
}