<?php

switch ($endpoint) {
    case 'posts':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($postController->getAllPosts());
                    break;
                case 'POST':
                    echo json_encode($postController->putPostData($input));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
			requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($postController->getPostById(['post_id' => $id]));
                    break;
                case 'PUT':
                    echo json_encode($postController->putPostData(array_merge($input, ['post_id' => $id])));
                    break;
                case 'DELETE':
                    echo json_encode($postController->deletePostById(['post_id' => $id]));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'posts_author':
        requireId($id);
        echo json_encode($postController->getPostsByAuthor(['author_id' => $id]));
        break;

    case 'posts_community':
        requireId($id);
        echo json_encode($postController->getPostsByCommunity(['community_id' => $id]));
        break;

    default:
        break;
}