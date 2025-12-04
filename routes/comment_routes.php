<?php

if ($endpoint === 'comments') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'POST':
                echo json_encode($commentController->createComment($input));
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($commentController->getCommentsByPost(['post_id' => $id]));
                break;
            case 'DELETE':
                echo json_encode($commentController->deleteComment(['comment_id' => $id]));
                break;
            default:
                sendResponse405();
                break;
        }
    }
}