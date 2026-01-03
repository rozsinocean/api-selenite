<?php

if ($endpoint === 'comments') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'POST':
                echo json_encode($commentController->createComment($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($commentController->getCommentsByPost(['post_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'DELETE':
                echo json_encode($commentController->deleteComment(['comment_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    }
}