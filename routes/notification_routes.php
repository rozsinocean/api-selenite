<?php

if ($requestUri == "/$api/notifications") {
    switch ($requestMethod) {
        case "GET":
            echo json_encode($notificationController->getUserNotifications());
            break;
        case "POST":
            echo json_encode($notificationController->createNotification($input));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/notifications/(\d+)/read$#", $requestUri, $matches)) {
    $notificationId = (int)$matches[1];
    switch ($requestMethod) {
        case "PATCH":
            echo json_encode($notificationController->markNotificationRead(['notification_id' => $notificationId]));
            break;
        default:
            sendResponse405();
            break;
    }
}