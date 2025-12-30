<?php

class Notification {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findNotificationsByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT 
                n.notification_id, 
                nt.name AS type, 
                n.sent_at, 
                un.read_flag, 
                n.by_id,
                c.name AS community_name -- Adicionamos o nome da comunidade
            FROM user_notifications un
            JOIN notifications n ON un.notification_id = n.notification_id
            JOIN notification_types nt ON n.type_id = nt.type_id
            -- Novo JOIN para buscar a comunidade baseada no by_id
            LEFT JOIN communities c ON n.by_id = c.community_id 
            WHERE un.user_id = :user_id
            ORDER BY n.sent_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createNotification($typeId, $by_id) {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (type_id, by_id)
            VALUES (:type_id, :by_id)
        ");
        $stmt->execute([
            'type_id' => $typeId,
            'by_id' => $by_id
        ]);
        return $this->db->lastInsertId();
    }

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
    
    public function assignNotificationToCommunityMembers($communityId, $notificationId) {
        $stmt = $this->db->prepare("
            SELECT user_id 
            FROM community_members 
            WHERE community_id = :community_id
            AND active = 1
        ");
        $stmt->execute(['community_id' => $communityId]);
        $members = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $insert = $this->db->prepare("
            INSERT INTO user_notifications (user_id, notification_id)
            VALUES (:user_id, :notification_id)
        ");

        foreach ($members as $userId) {
            $insert->execute([
                'user_id' => $userId,
                'notification_id' => $notificationId
            ]);
        }
    }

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