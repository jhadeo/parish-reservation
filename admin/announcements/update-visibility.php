<?php
session_start();
require_once '../../connect.php';

header('Content-Type: application/json');

// Basic authentication check (you should enhance this)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Validate input
if (!isset($_POST['announcement_id']) || !isset($_POST['visible'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$announcementId = intval($_POST['announcement_id']);
$visible = intval($_POST['visible']);

try {
    $stmt = $conn->prepare("UPDATE announcements SET visible = ? WHERE anc_id = ?");
    $stmt->bind_param("ii", $visible, $announcementId);
    $result = $stmt->execute();

    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
exit;