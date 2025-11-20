<?php

if ($requestUri == "/$api/comments") {
    switch ($requestMethod) {
        case "GET":
            echo json_encode($commentController->getCommentsByPost($input));
            break;
        case "POST":
            echo json_encode($commentController->createComment($input));
            break;
        default:
            sendResponse405();
            break;
    }
}
elseif (preg_match("#^/$api/comments/(\d+)$#", $requestUri, $matches)) {
    $commentId = (int)$matches[1];
    switch ($requestMethod) {
        case "DELETE":
            echo json_encode($commentController->deleteComment(['comment_id' => $commentId]));
            break;
        default:
            sendResponse405();
            break;
    }
}