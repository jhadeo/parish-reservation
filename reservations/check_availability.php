<?php
// Disable error output
error_reporting(0);
ini_set('display_errors', 0);

// Start output buffering to catch any unwanted output
ob_start();

session_start();
require_once '../connect.php';

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected date from the POST request
    $selectedDate = isset($_POST['date']) ? $_POST['date'] : null;
    
    if ($selectedDate) {
        try {
            // Update the query to match your database structure
            $sql = "SELECT eventTime FROM reservations WHERE eventDate = ? AND reservationstatus = 'reserved' OR reservationstatus = 'on-going'";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Database error: " . $conn->error);
            }
            
            $stmt->bind_param("s", $selectedDate);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Create an array of reserved times
            $reservedTimes = array();
            while ($row = $result->fetch_assoc()) {
                $reservedTimes[] = $row['eventTime'];
            }
            
            // Clear any output buffered so far
            ob_clean();
            
            // Set JSON header
            header('Content-Type: application/json');
            
            // Return the response
            echo json_encode([
                'status' => 'success',
                'reserved_times' => $reservedTimes,
                'debug' => [
                    'date' => $selectedDate,
                    'count' => count($reservedTimes)
                ]
            ]);
            exit;
            
        } catch (Exception $e) {
            ob_clean();
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
            exit;
        }
    } else {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'No date provided'
        ]);
        exit;
    }
} else {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}
?>