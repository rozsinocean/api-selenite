<?php

class CommunityMember {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findUserCommunities($userId) {
        $stmt = $this->db->prepare("
            SELECT c.*, cm.role_id, cm.plan, cm.start_date
            FROM community_members cm
            JOIN communities c ON c.community_id = cm.community_id
            WHERE cm.user_id = :user_id AND cm.active = 1
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isMember($data) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM community_members 
            WHERE user_id = :user_id 
              AND community_id = :community_id 
              AND active = 1
        ");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'community_id'=> $data['community_id']
        ]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0;
    }

    public function countMembers($communityId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total 
            FROM community_members 
            WHERE community_id = :community_id AND active = 1
        ");
        $stmt->execute(['community_id' => $communityId]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'];
    }

    public function saveMemberData($data) {
        $stmt = $this->db->prepare("
            INSERT INTO community_members 
            (user_id, community_id, role_id, plan, active, start_date, end_date)
            VALUES 
            (:user_id, :community_id, :role_id, :plan, 1, NOW(), NULL)
        ");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'community_id'=> $data['community_id'],
            'role_id' => $data['role_id'] ?? null,
            'plan' => $data['plan'] ?? null
        ]);
    }

    public function removeMemberData($data) {
        $stmt = $this->db->prepare("
            UPDATE community_members 
            SET active = 0, end_date = NOW()
            WHERE user_id = :user_id 
              AND community_id = :community_id 
              AND active = 1
        ");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'community_id'=> $data['community_id']
        ]);
    }
}