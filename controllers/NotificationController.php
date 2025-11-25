<?php

require_once 'models/Notification.php';
require_once 'utils/token.php';

class NotificationController {
    private $db;
    private $notification;

    public function __construct($db) {
        $this->db = $db;
        $this->notification = new Notification($db);
    }

    // Get all notifications for logged-in user
    public function getUserNotifications() {
        $userData = requireAuth();
        return $this->notification->findNotificationsByUser($userData['id']);
    }

    // Create and assign notification
    public function createNotification($data) {
        requireAuth();
        
        $typeId = filter_var($data['type_id'], FILTER_VALIDATE_INT);
        $text = filter_var($data['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $userId = filter_var($data['user_id'], FILTER_VALIDATE_INT);

        if (!$typeId || !$text || !$userId) {
            http_response_code(400);
            return ['error' => 'Invalid data'];
        }

        $notificationId = $this->notification->createNotification($typeId, $text);
        $this->notification->assignNotificationToUser($userId, $notificationId);

        return ['message' => 'Notification created successfully'];
    }

    // Mark as read
    public function markNotificationRead($params) {
        $userData = requireAuth();
        $notificationId = filter_var($params['notification_id'], FILTER_VALIDATE_INT);

        if (!$notificationId) {
            http_response_code(400);
            return ['error' => 'Invalid notification ID'];
        }

        $this->notification->markAsRead($userData['id'], $notificationId);
        return ['message' => 'Notification marked as read'];
    }
}