<?php

if ($requestUri == "/$api/follows" && $requestMethod == "GET") {
    echo json_encode(value: $followController->getFollowing());

} elseif (preg_match("#^/$api/follows/(\d+)$#", $requestUri, $matches)) {
    $id = (int)$matches[1];
    switch ($requestMethod) {
        case "POST":
            echo json_encode($followController->putFollowData(['follows_user_id' => $id]));
            break;
        case "DELETE":
            echo json_encode($followController->deleteFollowById(['follows_user_id' => $id]));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/follows/check/(\d+)$#", $requestUri, $matches)) {
    $followsUserId = (int)$matches[1];
    echo json_encode($followController->checkFollowing(["follows_user_id"=> $followsUserId]));

} elseif (preg_match("#^/$api/follows/count/(\d+)$#", $requestUri, $matches)) {
    $followsUserId = (int)$matches[1];
    echo json_encode($followController->getFollowerCount(['follows_user_id' => $followsUserId]));
}