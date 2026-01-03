<?php

switch ($endpoint) {
    case 'communities':
        if ($id === null) {
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityController->getAllCommunities(), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'POST':
                    echo json_encode($communityController->putCommunityData($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'PATCH':
                    echo json_encode($communityController->putCommunityData($input), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                default:
                    sendResponse405();
                    break;
            }
        } else {
            requireId($id);
            switch ($requestMethod) {
                case 'GET':
                    echo json_encode($communityController->getCommunityById(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                    break;
                case 'DELETE':
                    echo json_encode($communityController->deleteCommunityById(['community_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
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
                echo json_encode($communityController->getCommunitiesByUser(['user_id' => $id]), JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR);
                break;
            default:
                sendResponse405();
                break;
        }
        break;

    default:
        break;
}