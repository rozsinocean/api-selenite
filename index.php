<?php

header("Content-Type: application/json");
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Connection to the DB
require_once 'database/Connection.php';
$newConnection = new Connection();
$db = $newConnection->connect();

function sendResponse405() {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}

// Global variables
$api = 'api-selenite';

$input = json_decode(file_get_contents('php://input'), true);

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];


// Controllers
require_once 'controllers/UserController.php';
$userController = new UserController($db);

require_once 'controllers/AuthController.php';
$authController = new AuthController($db);

require_once 'controllers/PostController.php';
$postController = new PostController($db);

require_once 'controllers/LikeController.php';
$likeController = new LikeController($db);

require_once 'controllers/CommentController.php';
$commentController = new CommentController($db);

require_once 'controllers/CommunityController.php';
$communityController = new CommunityController($db);

require_once 'controllers/FollowController.php';
$followController = new FollowController($db);

require_once 'controllers/CommunityMemberController.php';
$communityMemberController = new CommunityMemberController($db);

require_once 'controllers/NotificationController.php'; //Need's to change
$notificationController = new NotificationController($db);

// Routes
require_once 'routes/user_routes.php';
require_once 'routes/auth_routes.php';
require_once 'routes/post_routes.php';
require_once 'routes/like_routes.php';
require_once 'routes/comment_routes.php';
require_once 'routes/community_routes.php';
require_once 'routes/follow_routes.php';
require_once 'routes/community_member_routes.php';
require_once 'routes/notification_routes.php';