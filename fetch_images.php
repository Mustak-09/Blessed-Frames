<?php
// fetch_images.php — Returns paginated list of photos as JSON
session_start();

header('Content-Type: application/json');

if (empty($_SESSION['admin_authenticated']) && empty($_SESSION['authenticated'])) {
        http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db.php';

$since = isset($_GET['since']) ? (int) $_GET['since'] : 0; // last known ID for live updates
$limit = 60; // max photos per full fetch

try {
    $db = getDB();

    if ($since > 0) {
        // Incremental fetch for live updates — only new photos
        $stmt = $db->prepare(
            'SELECT id, filename, filepath, filesize, uploaded_at
               FROM photos
              WHERE id > ?
           ORDER BY id DESC
              LIMIT 60'
        );
        $stmt->execute([$since]);
    } else {
        // Full initial fetch
        $stmt = $db->prepare(
            'SELECT id, filename, filepath, filesize, uploaded_at
               FROM photos
           ORDER BY id DESC
              LIMIT ?'
        );
        $stmt->execute([$limit]);
    }

    $photos = $stmt->fetchAll();

    // Add full URL to each photo
    foreach ($photos as &$photo) {
        $photo['url'] = $photo['filepath'];
    }
    unset($photo);

    $maxId = $photos ? max(array_column($photos, 'id')) : $since;

    echo json_encode([
        'success' => true,
        'photos'  => $photos,
        'count'   => count($photos),
        'max_id'  => $maxId,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
