<?php

if ($requestUri == "/$api/posts") {
	switch ($requestMethod) {
		case "GET":
			echo json_encode($postController->getAllPosts());
			break;
		case "POST":
			echo json_encode($postController->putPostData($input));
			break;
		default:
			sendResponse405();
			break;
	}
} elseif (preg_match("#^/$api/posts/(\d+)$#", $requestUri, $matches)) {
	$postId = (int)$matches[1];
	switch ($requestMethod) {
		case "GET":
			echo json_encode($postController->getPostById(['post_id' => $postId]));
			break;
		case "PUT":
			echo json_encode($postController->putPostData(array_merge($input, ['post_id' => $postId])));
			break;
		case "DELETE":
			echo json_encode($postController->deletePostById(['post_id' => $postId]));
			break;
		default:
			sendResponse405();
			break;
	}
} elseif (preg_match("#^/$api/posts/author/(\d+)$#", $requestUri, $matches)) {
	$authorId = (int)$matches[1];
	if ($requestMethod === "GET") {
		echo json_encode($postController->getPostsByAuthor(['author_id' => $authorId]));
	} else {
		sendResponse405();
	}
} elseif (preg_match("#^/$api/posts/community/(\d+)$#", $requestUri, $matches)) {
	$communityId = (int)$matches[1];
	if ($requestMethod === "GET") {
		echo json_encode($postController->getPostsByCommunity(['community_id' => $communityId]));
	} else {
		sendResponse405();
	}
}