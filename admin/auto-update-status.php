<?php
header('Content-Type: application/json');
ob_clean();

try {
    require_once('../connect.php');

    // Get today's date in Y-m-d format
    $today = date('Y-m-d');
    $today_time = time();

    // Update reservations where date matches today and status is 'reserved'
    $sql = "UPDATE reservations
SET reservationstatus = 'ongoing'
WHERE DATE(eventDate) = ? 
  AND TIME(eventTime) <= ? 
  AND reservationstatus = 'reserved';
";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $today, $today_time);

    if ($stmt->execute()) {
        $affected_rows = $stmt->affected_rows;
        echo json_encode([
            'success' => true,
            'message' => 'Updated ' . $affected_rows . ' reservations to ongoing status',
            'affected_rows' => $affected_rows
        ]);
    } else {
        throw new Exception('Failed to update reservations: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
