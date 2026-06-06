<?php
// login.php — Blessed Frames | Handles guest password authentication
session_start();

define('GALLERY_PASSWORD', 'gallery09');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input    = json_decode(file_get_contents('php://input'), true);
$password = trim($input['password'] ?? '');

if ($password === GALLERY_PASSWORD) {
    session_regenerate_id(true);
    $_SESSION['authenticated'] = true;
    $_SESSION['auth_time']     = time();
    $_SESSION['role']          = 'guest';
    echo json_encode(['success' => true]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Incorrect password. Please try again.']);
}
