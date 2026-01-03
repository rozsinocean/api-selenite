<?php

switch ($endpoint) {
    case 'community_members':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityMemberController->getMyCommunities(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityMemberController->getCommunitiesMembers(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'POST':
                    echo json_encode($communityMemberController->joinCommunity(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'DELETE':
                    echo json_encode($communityMemberController->leaveCommunity(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'community_members_check':
        requireId($id);
        echo json_encode($communityMemberController->checkMembership(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    case 'community_members_count':
        requireId($id);
        echo json_encode($communityMemberController->getMemberCount(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    default:
        break;
}