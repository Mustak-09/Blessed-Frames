<?php
// delete_photo.php — Blessed Frames | Admin-only photo deletion
session_start();

header('Content-Type: application/json');

// Strict admin-only access — no exceptions
if (empty($_SESSION['admin_authenticated'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized. Admin access required.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id    = isset($input['id']) ? (int) $input['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid photo ID.']);
    exit;
}

require_once 'db.php';

try {
    $db = getDB();

    // Fetch filepath before deleting
    $stmt = $db->prepare('SELECT filepath FROM photos WHERE id = ?');
    $stmt->execute([$id]);
    $photo = $stmt->fetch();

    if (!$photo) {
        http_response_code(404);
        echo json_encode(['error' => 'Photo not found.']);
        exit;
    }

    // Delete from database
    $del = $db->prepare('DELETE FROM photos WHERE id = ?');
    $del->execute([$id]);

    if ($del->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Photo could not be deleted from database.']);
        exit;
    }

    // Delete physical file from uploads folder
    $filePath = __DIR__ . '/' . ltrim($photo['filepath'], '/');
    $deleted  = false;
    if (file_exists($filePath)) {
        $deleted = @unlink($filePath);
    }

    echo json_encode([
        'success'      => true,
        'id'           => $id,
        'file_deleted' => $deleted,
        'message'      => 'Photo removed from gallery and storage.',
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
