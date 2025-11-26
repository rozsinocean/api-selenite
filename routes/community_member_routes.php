<?php

if ($requestUri == "/$api/community-members" && $requestMethod == "GET") {
    echo json_encode($communityMemberController->getMyCommunities());

} elseif (preg_match("#^/$api/community-members/(\d+)$#", $requestUri, $matches)) {
    $id = (int)$matches[1];
    switch ($requestMethod) {
        case "POST":
            echo json_encode($communityMemberController->joinCommunity(['community_id' => $id]));
            break;
        case "DELETE":
            echo json_encode($communityMemberController->leaveCommunity(['community_id' => $id]));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/community-members/check/(\d+)$#", $requestUri, $matches)) {
    $communityId = (int)$matches[1];
    echo json_encode($communityMemberController->checkMembership(["community_id"=> $communityId]));

} elseif (preg_match("#^/$api/community-members/count/(\d+)$#", $requestUri, $matches)) {
    $communityId = (int)$matches[1];
    echo json_encode($communityMemberController->getMemberCount(['community_id' => $communityId]));
}