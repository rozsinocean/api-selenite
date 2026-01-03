<?php

switch ($endpoint) {
    case 'posts':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($postController->getAllPosts(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'POST':
                    echo json_encode($postController->putPostData($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
			requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($postController->getPostById(['post_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'PUT':
                    echo json_encode($postController->putPostData(array_merge($input, ['post_id' => $id])), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'DELETE':
                    echo json_encode($postController->deletePostById(['post_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'posts_author':
        requireId($id);
        echo json_encode($postController->getPostsByAuthor(['author_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    case 'posts_community':
        requireId($id);
        echo json_encode($postController->getPostsByCommunity(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    default:
        break;
}