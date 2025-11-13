<?php

if ($requestMethod == 'POST') {
	switch($requestUri) {
		case "/$api/auth/login":
			echo json_encode($authController->login($input));
			break;
		case "/$api/auth/register":
			echo json_encode($authController->register($input));
			break;
	}
} elseif ($requestMethod == 'GET') {
	if ($requestUri == "/$api/auth/verify") {
		echo json_encode($authController->verify($input));
	}
}
