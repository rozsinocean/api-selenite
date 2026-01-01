<?php

if ($endpoint === 'conversations') {
    switch ($requestMethod) {
        case 'GET':
            echo json_encode($conversationController->getUserConversations());
            break;
        default:
            sendResponse405();
            break;
    }
}