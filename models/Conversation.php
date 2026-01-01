<?php

class Conversation {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findConversationsByUser($userId) {
        $stmt = $this->db->prepare(
            "SELECT 
                c.conversation_id, 
                comm.community_id, 
                comm.name,
                comm.avatar, 
                comm.avatar_mime,
                m.text AS last_message, 
                m.sent_at AS last_message_time, 
                u.name AS last_message_author,
                CASE 
                    WHEN m.sent_at > lr.last_read_at OR lr.last_read_at IS NULL THEN 1 
                    ELSE 0 
                END AS is_unread
            FROM conversations c
            INNER JOIN communities comm ON c.community_id = comm.community_id
            LEFT JOIN community_members cm ON comm.community_id = cm.community_id AND cm.user_id = :user_id
            LEFT JOIN (
                SELECT m1.conversation_id, m1.text, m1.sent_at, m1.user_id
                FROM messages m1
                WHERE m1.message_id = (
                    SELECT MAX(message_id) 
                    FROM messages m2 
                    WHERE m2.conversation_id = m1.conversation_id
                )
            ) m ON c.conversation_id = m.conversation_id
            LEFT JOIN users u ON m.user_id = u.user_id
            LEFT JOIN user_conversation_last_read lr ON c.conversation_id = lr.conversation_id AND lr.user_id = :user_id
            
            WHERE (cm.user_id = :user_id AND cm.active = 1) 
            OR comm.user_id = :user_id
            
            GROUP BY c.conversation_id
            ORDER BY m.sent_at DESC
        ");
        
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveConversation($communityId) {
        $stmt = $this->db->prepare("
            INSERT INTO conversations (community_id)
            VALUES (:community_id)
        ");
        $stmt->execute([
            'community_id' => $communityId
        ]);
    }

    public function updateLastRead($userId, $conversationId) {
        $stmt = $this->db->prepare("
            INSERT INTO user_conversation_last_read (user_id, conversation_id, last_read_at)
            VALUES (:user_id, :conversation_id, NOW())
            ON DUPLICATE KEY UPDATE last_read_at = NOW()
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'conversation_id' => $conversationId
        ]);
}
}