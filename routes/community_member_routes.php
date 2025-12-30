<?php

switch ($endpoint) {
    case 'community_members':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityMemberController->getMyCommunities());
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityMemberController->getCommunitiesMembers(['community_id' => $id]));
                    break;
                case 'POST':
                    echo json_encode($communityMemberController->joinCommunity(['community_id' => $id]));
                    break;
                case 'DELETE':
                    echo json_encode($communityMemberController->leaveCommunity(['community_id' => $id]));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'community_members_check':
        requireId($id);
        echo json_encode($communityMemberController->checkMembership(['community_id' => $id]));
        break;

    case 'community_members_count':
        requireId($id);
        echo json_encode($communityMemberController->getMemberCount(['community_id' => $id]));
        break;

    default:
        break;
}