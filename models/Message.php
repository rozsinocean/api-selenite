<?php

class Message {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function findMessagesByConversation($conversationId) {
        $stmt = $this->db->prepare("
            SELECT m.*, u.name, u.avatar, u.avatar_mime
            FROM messages m
            JOIN users u ON m.user_id = u.user_id
            WHERE m.conversation_id = :conversation_id
            ORDER BY m.sent_at ASC
        ");
        $stmt->execute(['conversation_id' => $conversationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveMessage($data) {
        $stmt = $this->db->prepare("
        INSERT INTO messages (conversation_id, user_id, text, image, mime, sent_at)
        VALUES (:conversation_id, :user_id, :text, :image, :mime, NOW())
    ");
    return $stmt->execute([
        'conversation_id' => $data['conversation_id'],
        'user_id' => $data['user_id'],
        'text' => $data['text'] ?? null,
        'image' => $data['image'] ?? null,
        'mime' => $data['mime'] ?? null
    ]);
    }
}