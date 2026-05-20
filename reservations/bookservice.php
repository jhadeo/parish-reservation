<?php
session_start();  // Start the session to access session variables

// Check if the user is logged in (i.e., the session variable 'user_id' is set)
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header('Location: ../login.php');
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Reservation</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="BookServiceStyle.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../assets/parishlogo.png" alt="Church Logo" class="logo">
            <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
        </div>
        <nav>
            <a href="../user/dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="bookservice.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Book a Reservation</span>
            </a>
            <a href="../user/view-reservations/view-reservations.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>View Reservations</span>
            </a>
            <a href="../user/profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </nav>
        <a href="../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <div class="main-content">
        <h1 class="reservation-title">Event Reservation</h1>
        <p class="reservation-subtitle">Select a time and date for your event</p>
        <form action="process_reservation.php" method="post">
            <div class="form-group">
                <label class="form-label">Event Type</label>
                <div class="event-type-dropdown">
                    <select class="form-select" id="eventType" name="event_type">
                        <option value="">Select Event Type</option>
                        <option value="1">Mass</option>
                        <option value="2">Wedding</option>
                        <option value="3">Christening</option>
                        <option value="4">Funeral Mass</option>
                        <option value="5">Home Blessing</option>
                    </select>
                </div>
            </div>
            <!--time picker-->
            <div class="datetime-picker-container">
                <h2>Date & Time Selection</h2>
                <div class="picker-group">
                    <div class="date-picker-group">
                        <label class="date-label" for="appointment-date">Select Date</label>
                        <div class="date-input-container">
                            <input
                                type="date"
                                id="appointment-date"
                                class="date-input"
                                min="2024-11-16"
                                name="event_date"
                                required>
                            <!-- <span class="date-icon">📅</span> -->
                        </div>
                    </div>
                    <br>
                    <div class="time-picker-group">
                        <label class="time-label" for="appointment-time">Select Time</label>
                        <div class="time-input-container">
                            <input
                                type="time"
                                id="appointment-time"
                                class="time-input"
                                min="09:00"
                                max="17:00"
                                step="900"
                                name="event_time"
                                required
                                readonly>
                            <!-- <span class="time-icon">⌚</span> -->
                        </div>
                    </div>

                    <div class="time-suggestions">
                        <button class="suggestion-button" data-time="09:00" type="button">9:00 AM</button>
                        <button class="suggestion-button" data-time="10:00" type="button">10:00 AM</button>
                        <button class="suggestion-button" data-time="11:00" type="button">11:00 AM</button>
                        <button class="suggestion-button" data-time="13:00" type="button">1:00 PM</button>
                        <button class="suggestion-button" data-time="14:00" type="button">2:00 PM</button>
                        <button class="suggestion-button" data-time="15:00" type="button">3:00 PM</button>
                        <button class="suggestion-button" data-time="16:00" type="button">4:00 PM</button>
                    </div>

                    <div class="time-notice">
                        Available hours: 9:00 AM - 5:00 PM<br>
                        Time slots are in 15-minute intervals
                    </div>
                </div>
                <!--time picker-->
                <br>
                <br>
                <div class="form-group">
                    <label class="form-label">Number Attendees</label>
                    <input type="number" class="form-input" placeholder="Enter Number of Attendees" name="attendees">
                </div>

                <div class="form-group">
                    <label class="form-label">Additional Notes (Put address here for home blessing)</label>
                    <textarea class="form-textarea" name="notes" rows="4" placeholder="Enter any special requirements or notes"></textarea>
                </div>

                <button class="custom-button" type="submit">Reserve Event</button>
        </form>
    </div>

    <script src="BookServiceJS.js"></script>
</body>

</html>