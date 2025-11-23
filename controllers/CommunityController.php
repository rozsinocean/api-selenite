<?php

require_once 'utils/token.php';
require_once 'utils/image_verification.php';
require_once 'models/Community.php';

class CommunityController {
    private $community;

    public function __construct($db) {
        $this->community = new Community($db);
    }

    public function putCommunityData($data) {
        $userData = requireAuth();
        
        list($decodedBackground, $backgroundMime) = imageVerification($data['background'], $data['background_mime'], 'background');
        list($decodedAvatar, $avatarMime) = imageVerification($data['avatar'], $data['avatar_mime'], 'avatar');


        $filteredData = [
            'user_id' => $userData['id'],
            'name' => !empty($data['name']) ? filter_var($data['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'category' => !empty($data['category']) ? filter_var($data['category'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'background' => !empty($data['background']) ? $decodedBackground : null,
            'background_mime' => $backgroundMime,
            'avatar' => !empty($data['avatar']) ? $decodedAvatar : null,
            'avatar_mime' => $avatarMime,
        ];

        if (empty($filteredData['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Community must have a name']);
            exit;
        }

        $this->community->saveCommunityData($filteredData);
        return ['message' => 'Community saved successfully'];
    }

    public function getAllCommunities() {
        requireAuth();
        $communities = $this->community->findAllCommunities();

        foreach ($communities as &$community) {
            if (!empty($community['avatar'])) {
                $community['avatar'] = base64_encode($community['avatar']);
            }
            if (!empty($community['background'])) {
                $community['background'] = base64_encode($community['background']);
            }
        }
        return $communities;
    }

    public function getCommunityById($params) {
        requireAuth();
        $communityId = filter_var($params['community_id'] ?? null, FILTER_VALIDATE_INT);

        if ($communityId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid community ID']);
            exit;
        }

        $community = $this->community->findCommunityById($communityId);

        if (!$community) {
            http_response_code(404);
            echo json_encode(['error' => 'Community not found']);
            exit;
        }

        if (!empty($community['avatar'])) {
            $community['avatar'] = base64_encode($community['avatar']);
        }
        if (!empty($community['background'])) {
            $community['background'] = base64_encode($community['background']);
        }

        return $community;
    }

    public function getCommunitiesByUser($params) {
        requireAuth();
        $userId = filter_var($params['user_id'] ?? null, FILTER_VALIDATE_INT);

        if ($userId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid user ID']);
            exit;
        }

        $communities = $this->community->findCommunitiesByUser($userId);

        foreach ($communities as &$community) {
            if (!empty($community['avatar'])) {
                $community['avatar'] = base64_encode($community['avatar']);
            }
            if (!empty($community['background'])) {
                $community['background'] = base64_encode($community['background']);
            }
        }

        return $communities;
    }

    public function deleteCommunityById($params) {
        $userData = requireAuth();
        $communityId = filter_var($params['community_id'] ?? null, FILTER_VALIDATE_INT);

        if ($communityId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid community ID']);
            exit;
        }

        $community = $this->community->findCommunityById($communityId);

        if (!$community) {
            http_response_code(404);
            echo json_encode(['error' => 'Community not found']);
            exit;
        }

        if ($community['user_id'] !== $userData['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'You are not allowed to delete this community']);
            exit;
        }

        $this->community->removeCommunity($communityId, $userData['id']);
        return ['message' => 'Community deleted successfully'];
    }
}