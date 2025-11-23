<?php
require_once 'config.php';

function imageVerification($image, $mime, $label = 'image') {
    $allowedMimes = ['image/png', 'image/jpeg', 'image/gif'];

    $imageMime = !empty($mime) ? trim($mime) : null;
    if ($imageMime && !in_array($imageMime, $allowedMimes, true)) {
        http_response_code(400);
        echo json_encode(['error' => "Unsupported {$label} type"]);
        exit;
    }

    if (!empty($image)) {
        $decodedImage = base64_decode($image, true);
        if ($decodedImage === false || strlen($decodedImage) > MAX_FILE_SIZE) {
            http_response_code(400);
            echo json_encode(['error' => ucfirst($label) . " too large. Max " . (MAX_FILE_SIZE/1024) . " KB allowed"]);
            exit;
        }

        return [$decodedImage, $imageMime];
    }

    return [null, $imageMime];
}