<?php

switch ($endpoint) {
    case 'communities':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityController->getAllCommunities());
                    break;
                case 'POST':
                    echo json_encode($communityController->putCommunityData($input));
                    break;
                case 'PATCH':
                    echo json_encode($communityController->putCommunityData($input));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityController->getCommunityById(['community_id' => $id]));
                    break;
                case 'DELETE':
                    echo json_encode($communityController->deleteCommunityById(['community_id' => $id]));
                    break;
                default:
                    sendResponse405();
                    break;
            }
        }
        break;

    case 'communities_user':
        requireId($id);
        switch ($requestMethod) {
            case 'GET':
                echo json_encode($communityController->getCommunitiesByUser(['user_id' => $id]));
                break;
            default:
                sendResponse405();
                break;
        }
        break;

    default:
        break;
}