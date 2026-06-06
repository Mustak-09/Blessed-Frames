<?php
// upload.php — Handles photo uploads
session_start();

header('Content-Type: application/json');

// Auth check
if (empty($_SESSION['authenticated'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db.php';

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$maxSize      = 10 * 1024 * 1024; // 10 MB

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'File too large (server limit).',
        UPLOAD_ERR_FORM_SIZE  => 'File too large (form limit).',
        UPLOAD_ERR_PARTIAL    => 'File only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'No file uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
        UPLOAD_ERR_CANT_WRITE => 'Cannot write file to disk.',
        UPLOAD_ERR_EXTENSION  => 'Upload stopped by extension.',
    ];
    $code    = $_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE;
    $message = $errorMessages[$code] ?? 'Unknown upload error.';
    http_response_code(400);
    echo json_encode(['error' => $message]);
    exit;
}

$file = $_FILES['photo'];

// Validate MIME type
$finfo    = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.']);
    exit;
}

// Validate size
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'File too large. Maximum 10 MB allowed.']);
    exit;
}

// Generate unique filename
$ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$newName  = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$destPath = $uploadDir . $newName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save file. Please try again.']);
    exit;
}

// Save to database
try {
    $db   = getDB();
    $stmt = $db->prepare(
        'INSERT INTO photos (filename, filepath, filesize) VALUES (?, ?, ?)'
    );
    $stmt->execute([$newName, 'uploads/' . $newName, $file['size']]);
    $id = $db->lastInsertId();

    echo json_encode([
        'success'  => true,
        'id'       => $id,
        'filename' => $newName,
        'url'      => 'uploads/' . $newName,
    ]);
} catch (PDOException $e) {
    // Clean up file if DB insert fails
    @unlink($destPath);
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
