<?php

require_once 'utils/token.php';
require_once 'models/CommunityMember.php';
require_once 'models/Community.php';
require_once 'models/User.php';

class CommunityMemberController {
    private $db;
    private $communityMember;
    private $community;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->communityMember = new CommunityMember($db);
        $this->community = new Community($db);
        $this->user = new User($db);
    }

    public function getMyCommunities() {
        $userData = requireAuth();
        return $this->communityMember->findUserCommunities($userData['id']);
    }

    public function getCommunitiesMembers($params) {
        requireAuth();

        $filteredData = [
            'community_id' => filter_var($params['community_id'], FILTER_VALIDATE_INT),
        ];
        
        $members = $this->user->findUsersByCommunityId($filteredData['community_id']);
        foreach ($members as &$user) {
            if (!empty($user['avatar'])) {
                $user['avatar'] = base64_encode($user['avatar']);
            }
        }
        
        return $members;
    }

    public function checkMembership($params) {
        $userData = requireAuth();
        
        $filteredData = [
            'user_id' => $userData['id'],
            'community_id' => filter_var($params['community_id'], FILTER_VALIDATE_INT),
        ];

        if ($filteredData['community_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid IDs']);
            exit;
        }

        return ['is_member' => $this->communityMember->isMember($filteredData)];
    }

    public function getMemberCount($params) {
        requireAuth(); 
        
        $communityId = filter_var($params['community_id'] ?? null, FILTER_VALIDATE_INT);
        if ($communityId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid community ID']);
            exit;
        }
        return ['member_count' => $this->communityMember->countMembers($communityId)];
    }

    public function joinCommunity($params) {
        try {
            $this->db->beginTransaction();
            $userData = requireAuth();
            
            $input = json_decode(file_get_contents('php://input'), true);

            $filteredData = [
                'user_id' => $userData['id'],
                'community_id' => filter_var($params['community_id'], FILTER_VALIDATE_INT),
                'role_id' => isset($input['role_id']) ? filter_var($input['role_id'], FILTER_VALIDATE_INT) : null,
                'plan' => isset($input['plan']) ? strip_tags($input['plan']) : null
            ];
            
            if ($filteredData['community_id'] <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid ID']);
                exit;
            }

            $targetCommunity = $this->community->findCommunityById($filteredData['community_id']);

            if (!$targetCommunity) {
                http_response_code(404);
                echo json_encode(['error' => 'Community not found']);
                exit;
            }

            if ($targetCommunity['user_id'] == $userData['id']) {
                http_response_code(403);
                echo json_encode(['error' => 'Owners cannot join their own community as a member']);
                exit;
            }

            if($this->communityMember->isMember($filteredData)) {
                http_response_code(400);
                echo json_encode(['error'=> 'Already a member']);
                exit;
            }
            
            $this->communityMember->saveMemberData($filteredData);
            
            $this->db->commit();
            return ['message' => 'Joined community successfully'];
        } catch (Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error'=> $e->getMessage()]);
            exit;
        }
    }

    public function leaveCommunity($params) {
        $userData = requireAuth();
        
        $filteredData = [
            'user_id' => $userData['id'],
            'community_id' => filter_var($params['community_id'] ?? null, FILTER_VALIDATE_INT)
        ];

        if ($filteredData['community_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid ID']);
            exit;
        }
        
        $this->communityMember->removeMemberData($filteredData);
        return ['message' => 'Left community successfully'];
    }
}