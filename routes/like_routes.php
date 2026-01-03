<?php

if ($endpoint === 'likes') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($likeController->getLikesByUser($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'POST':
                echo json_encode($likeController->addLike($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($likeController->countLikes(['post_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            case 'DELETE':
                echo json_encode($likeController->removeLike(['post_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
    }
}