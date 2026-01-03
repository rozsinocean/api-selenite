<?php

if ($endpoint === 'conversations') {
    switch ($requestMethod) {
        case 'GET':
            echo json_encode($conversationController->getUserConversations(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
            break;
        default:
            sendResponse405();
            break;
    }
}