<?php

if ($requestUri == "/$api/comments") {
    switch ($requestMethod) {
        case "POST":
            echo json_encode($commentController->createComment($input));
            break;
        default:
            sendResponse405();
            break;
    }
}
elseif (preg_match("#^/$api/comments/(\d+)$#", $requestUri, $matches)) {
    $id = (int)$matches[1];
    switch ($requestMethod) {
        case "GET":
            echo json_encode($commentController->getCommentsByPost(['post_id' => $id]));
            break;
        case "DELETE":
            echo json_encode($commentController->deleteComment(['comment_id' => $id]));
            break;
        default:
            sendResponse405();
            break;
    }
}