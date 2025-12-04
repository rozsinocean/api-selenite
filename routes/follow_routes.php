<?php

switch ($endpoint) {
    case 'follows':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($followController->getFollowing());
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'POST':
                    echo json_encode($followController->putFollowData(['follows_user_id' => $id]));
                    break;
                case 'DELETE':
                    echo json_encode($followController->deleteFollowById(['follows_user_id' => $id]));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'follows_check':
        requireId($id);
        echo json_encode($followController->checkFollowing(['follows_user_id' => $id]));
        break;

    case 'follows_count':
        requireId($id);
        echo json_encode($followController->getFollowerCount(['follows_user_id' => $id]));
        break;

    default:
        break;
}