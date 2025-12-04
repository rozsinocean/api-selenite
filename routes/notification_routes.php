<?php

if ($endpoint === 'notifications') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($notificationController->getUserNotifications());
                break;
            case 'POST':
                echo json_encode($notificationController->createNotification($input));
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'PATCH':
                echo json_encode($notificationController->markNotificationRead(['notification_id' => $id]));
                break;
            default:
                sendResponse405();
                break;
        }
    }
}