<?php

if ($requestUri == "/$api/likes") {
    switch ($requestMethod) {
        case "GET":
            echo json_encode($likeController->getLikesByUser($input));
            break;
        case "POST":
            echo json_encode($likeController->addLike($input));
            break;
        default:
            sendResponse405();
            break;
    }
} elseif (preg_match("#^/$api/likes/(\d+)$#", $requestUri, $matches)) {
    $postId = (int)$matches[1];
    switch ($requestMethod) {
        case "DELETE":
            echo json_encode($likeController->removeLike(['post_id' => $postId]));
            break;
        case "GET":
            echo json_encode($likeController->countLikes(['post_id' => $postId]));
            break;
        default:
            sendResponse405();
            break;
    }
}