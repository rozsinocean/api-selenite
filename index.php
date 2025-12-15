<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit; // stop here, no need to load DB or routes
}

// Connection to the DB
require_once 'database/Connection.php';
$newConnection = new Connection();
$db = $newConnection->connect();

// Global functionsita 
function sendResponse405() {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
}

function requireId($id) {
    if ($id === null) {
        http_response_code(404);
        echo json_encode(["error" => "Missing or invalid ID"]);
        exit;
    }
}

// Global variables
$api = 'api-selenite';

$input = json_decode(file_get_contents('php://input'), true);

$endpoint = isset($_GET['endpoint']) ? trim($_GET['endpoint']) : null;
$id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : null;
$requestMethod = isset($_GET['method']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : null;

if ($endpoint === 'root') {
    echo json_encode(['message' => 'You are in the root']);
}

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