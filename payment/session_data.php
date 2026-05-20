<?php
session_start();

// Check if session variables are set, otherwise use a fallback value
$fullName = isset($_SESSION['fullName']) ? $_SESSION['fullName'] : 'N/A';
$dp = isset($_SESSION['dp_amount']) ? $_SESSION['dp_amount'] : 0;
$eventName = isset($_SESSION['event_name']) ? $_SESSION['event_name'] : 'N/A';
$eventDate = isset($_SESSION['event_date']) ? $_SESSION['event_date'] : null;
$eventTime = isset($_SESSION['event_time']) ? $_SESSION['event_time'] : null;
$attendees = isset($_SESSION['attendees']) ? $_SESSION['attendees'] : 'N/A';
$notes = isset($_SESSION['notes']) ? $_SESSION['notes'] : 'No notes provided';


$data = [
    'fullname' => $fullName,
    'event_name' => $eventName,
    'event_date' => $eventDate,
    'event_time' => $eventTime,
    'attendees' => $attendees,
    'notes' => $notes,
    'dp' => $dp
];

// Output the data as JSON
echo json_encode($data);
?>