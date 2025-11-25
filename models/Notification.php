<?php

class Notification {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Get all notifications for a user
    public function findNotificationsByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT n.notification_id, nt.name AS type, n.text, n.sent_at, un.read_flag
            FROM user_notifications un
            JOIN notifications n ON un.notification_id = n.notification_id
            JOIN notification_types nt ON n.type_id = nt.type_id
            WHERE un.user_id = :user_id
            ORDER BY n.sent_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new notification
    public function createNotification($typeId, $text) {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (type_id, text)
            VALUES (:type_id, :text)
        ");
        $stmt->execute([
            'type_id' => $typeId,
            'text' => $text
        ]);
        return $this->db->lastInsertId();
    }

    // Assign notification to a user
    public function assignNotificationToUser($userId, $notificationId) {
        $stmt = $this->db->prepare("
            INSERT INTO user_notifications (user_id, notification_id)
            VALUES (:user_id, :notification_id)
        ");
        $stmt->execute([
            'user_id' => $userId,
            'notification_id' => $notificationId
        ]);
    }

    // Mark notification as read
    public function markAsRead($userId, $notificationId) {
        $stmt = $this->db->prepare("
            UPDATE user_notifications
            SET read_flag = TRUE
            WHERE user_id = :user_id AND notification_id = :notification_id
        ");
        $stmt->execute([
            'user_id' => $userId,
            'notification_id' => $notificationId
        ]);
    }
}