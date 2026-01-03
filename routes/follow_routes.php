<?php

switch ($endpoint) {
    case 'follows':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($followController->getFollowing(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'POST':
                    echo json_encode($followController->putFollowData(['follows_user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'DELETE':
                    echo json_encode($followController->deleteFollowById(['follows_user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'follows_check':
        requireId($id);
        echo json_encode($followController->checkFollowing(['follows_user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    case 'follows_count':
        requireId($id);
        echo json_encode($followController->getFollowerCount(['follows_user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        break;

    default:
        break;
}