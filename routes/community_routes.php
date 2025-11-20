<?php

if ($requestUri == "/$api/communities") {
    switch ($requestMethod) {
        case "GET":
            echo json_encode($communityController->getAllCommunities());
            break;
        case "POST":
            echo json_encode($communityController->putCommunityData($input));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/communities/(\d+)$#", $requestUri, $matches)) {
    $communityId = (int)$matches[1];
    switch ($requestMethod) {
        case "GET":
            echo json_encode($communityController->getCommunityById(['community_id' => $communityId]));
            break;
        case "DELETE":
            echo json_encode($communityController->deleteCommunityById(['community_id' => $communityId]));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/communities/user/(\d+)$#", $requestUri, $matches)) {
    $userId = (int)$matches[1];
    switch ($requestMethod) {
        case "GET":
            echo json_encode($communityController->getCommunitiesByUser(['user_id' => $userId]));
            break;
        default:
            sendResponse405();
            break;
    }
}