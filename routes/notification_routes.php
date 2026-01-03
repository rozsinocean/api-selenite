<?php

if ($endpoint === 'notifications') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($notificationController->getUserNotifications(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'POST':
                echo json_encode($notificationController->createNotification($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'PATCH':
                echo json_encode($notificationController->markNotificationRead(['notification_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    }
}