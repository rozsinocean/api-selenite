<?php

if ($endpoint === 'likes') {
    if ($id === null) {
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($likeController->getLikesByUser($input));
                break;
            case 'POST':
                echo json_encode($likeController->addLike($input));
                break;
            default:
                sendResponse405();
                break;
        }
    } else {
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($likeController->countLikes(['post_id' => $id]));
                break;
            case 'DELETE':
                echo json_encode($likeController->removeLike(['post_id' => $id]));
                break;
            default:
                sendResponse405();
                break;
        }
    }
}