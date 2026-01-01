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

    public function getUserNotifications() {
        $userData = requireAuth();
        $notifications = $this->notification->findNotificationsByUser($userData['id']);

        foreach ($notifications as &$notification) {
            $rawAvatar = $notification['user_avatar'] ?? $notification['community_avatar'] ?? null;
            $rawMime = $notification['user_mime'] ?? $notification['community_mime'] ?? null;

            $notification['avatar'] = $rawAvatar ? base64_encode($rawAvatar) : null;
            $notification['avatar_mime'] = $rawMime ?? null;

            unset(
                $notification['user_avatar'], 
                $notification['community_avatar'], 
                $notification['user_mime'], 
                $notification['community_mime']
            );
        }

        return $notifications;
    }

    public function createNotification($data) {
        requireAuth();
        
        $typeId = filter_var($data['type_id'], FILTER_VALIDATE_INT);
        $userId = !empty($data['user_id']) ? filter_var($data['user_id'], FILTER_VALIDATE_INT) : null;
        $communityId = !empty($data['community_id']) ? filter_var($data['community_id'], FILTER_VALIDATE_INT) : null;

        if (!($typeId || $userId) && !($typeId || $communityId)) {
            http_response_code(400);
            return ['error' => 'Invalid data'];
        }
        
        if ($userId) {
            $notificationId = $this->notification->createNotification($typeId, $userId);
            $this->notification->assignNotificationToFollowers($userId, $notificationId);
        } else {
            $notificationId = $this->notification->createNotification($typeId, $communityId);
            $this->notification->assignNotificationToCommunityMembers($communityId, $notificationId);
        }

        return ['message' => 'Notification created successfully'];
    }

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