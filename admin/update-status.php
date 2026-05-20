<?php
// Prevent any output before headers
ob_start();

// Set JSON header
header('Content-Type: application/json');

// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Function to send JSON response
function sendJsonResponse($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit;
}

try {
    session_start();

    // Check authentication
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['isAdmin']) || !$_SESSION['isAdmin']) {
        sendJsonResponse(false, 'Unauthorized access');
    }

    require_once('../connect.php');

    // Check connection
    if ($conn->connect_error) {
        sendJsonResponse(false, 'Database connection failed: ' . $conn->connect_error);
    }

    // Validate input
    if (!isset($_POST['reservationId']) || !isset($_POST['type']) || !isset($_POST['status'])) {
        sendJsonResponse(false, 'Missing required parameters');
    }

    $reservationId = $conn->real_escape_string($_POST['reservationId']);
    $type = $conn->real_escape_string($_POST['type']);
    $status = $conn->real_escape_string($_POST['status']);

    if ($type === 'event') {
        $sql = "UPDATE reservations SET reservationstatus = ? WHERE reservationID = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            sendJsonResponse(false, 'Failed to prepare statement: ' . $conn->error);
        }

        $stmt->bind_param('si', $status, $reservationId);

        if (!$stmt->execute()) {
            $stmt->close();
            sendJsonResponse(false, 'Failed to execute statement: ' . $stmt->error);
        }

        $stmt->close();
        sendJsonResponse(true, 'Status updated successfully', [
            'reservationId' => $reservationId,
            'type' => $type,
            'status' => $status
        ]);

    } elseif ($type === 'payment') {
        $conn->begin_transaction();

        try {
            $paymentStatus = match ($status) {
                'Fully Paid' => 1,
                'Downpayment' => 0,
                'Not Paid' => 0,
                default => 0
            };

            if ($status === 'Fully Paid') {
                $getPriceSql = "SELECT e.price 
                               FROM event e 
                               JOIN reservations r ON r.eventID = e.eventID 
                               WHERE r.reservationID = ?";
                $priceStmt = $conn->prepare($getPriceSql);
                
                if (!$priceStmt) {
                    throw new Exception('Failed to prepare price statement: ' . $conn->error);
                }

                $priceStmt->bind_param('i', $reservationId);
                $priceStmt->execute();
                $result = $priceStmt->get_result();
                
                if ($row = $result->fetch_assoc()) {
                    $fullPrice = $row['price'];
                    $priceStmt->close();

                    $sql = "UPDATE payments p 
                            JOIN reservations r ON r.paymentID = p.paymentID 
                            SET p.paymentFull = ?, 
                                p.amount = ? 
                            WHERE r.reservationID = ?";
                    $stmt = $conn->prepare($sql);
                    
                    if (!$stmt) {
                        throw new Exception('Failed to prepare payment statement: ' . $conn->error);
                    }

                    $stmt->bind_param('idi', $paymentStatus, $fullPrice, $reservationId);
                } else {
                    $priceStmt->close();
                    throw new Exception('Event price not found');
                }
            } else {
                $sql = "UPDATE payments p 
                        JOIN reservations r ON r.paymentID = p.paymentID 
                        SET p.paymentFull = ? 
                        WHERE r.reservationID = ?";
                $stmt = $conn->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception('Failed to prepare payment statement: ' . $conn->error);
                }

                $stmt->bind_param('ii', $paymentStatus, $reservationId);
            }

            if (!$stmt->execute()) {
                throw new Exception('Failed to update payment: ' . $stmt->error);
            }

            $stmt->close();
            $conn->commit();
            
            sendJsonResponse(true, 'Status updated successfully', [
                'reservationId' => $reservationId,
                'type' => $type,
                'status' => $status
            ]);

        } catch (Exception $e) {
            if (isset($stmt)) {
                $stmt->close();
            }
            $conn->rollback();
            sendJsonResponse(false, $e->getMessage());
        }
    } else {
        sendJsonResponse(false, 'Invalid update type');
    }

} catch (Exception $e) {
    sendJsonResponse(false, 'Unexpected error: ' . $e->getMessage());
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}