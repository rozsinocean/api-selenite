<?php

if ($endpoint === 'messages') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'POST':
                echo json_encode($messageController->sendMessage($input));
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($messageController->getMessages($id));
                break;
            default:
                sendResponse405();
                break;
        }
    }
}