<?php

if ($endpoint === 'messages') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'POST':
                echo json_encode($messageController->sendMessage($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($messageController->getMessages($id), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    }
}