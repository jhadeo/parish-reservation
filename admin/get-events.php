<?php
session_start();
require_once('../connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Updated query to include finished events and reservation status
$query = "SELECT 
    r.reservationID as id,
    r.eventDate as date,
    r.eventTime as time,
    e.eventName as type,
    r.number_of_attendees as attendees,
    r.additional_notes as details,
    r.reservationstatus as status,
    u.userFirstName,
    u.userLastName,
    p.amount as payment_amount,
    p.paymentType,
    p.reference_number
    FROM reservations r
    JOIN event e ON r.eventID = e.eventID
    JOIN users u ON r.reserveUserID = u.userID
    JOIN payments p ON r.paymentID = p.paymentID
    WHERE r.reservationstatus IN ('Reserved', 'Ongoing', 'Finished')
    ORDER BY r.eventDate, r.eventTime";

$result = $conn->query($query);
$events = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format the time to 12-hour format with AM/PM
        $time = date('g:i A', strtotime($row['time']));
        
        // Create "Details" string
        $details = sprintf(
            "%s for %s %s",
            $row['type'],
            $row['userFirstName'],
            $row['userLastName']
        );

        // Create "Payment" string
        $payment = sprintf(
            "₱%.2f via %s\nRef #: %s",
            $row['payment_amount'],
            $row['paymentType'],
            $row['reference_number']
        );

        // Add formatted event to array
        $events[] = array(
            'id' => $row['id'],
            'date' => $row['date'],
            'type' => $row['type'],
            'time' => $time,
            'attendees' => $row['attendees'],
            'details' => trim($details),
            'payment' => trim($payment),
            'status' => strtolower($row['status'])
        );
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($events);