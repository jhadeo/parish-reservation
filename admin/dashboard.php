<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['isAdmin'] != 1) {
    // Redirect to login or access denied page
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.10.2/main.min.js"></script>
    <script src="calendar.js" defer></script>

</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../assets/parishlogo.png" alt="Church Logo" class="logo">
        </div>
        <nav>
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="admin-manage.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Manage Reservations</span>
            </a>
            <a href="reports/reports.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>Reports</span>
            </a>

            <a href="profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="announcements/announcements.php" class="menu-item">
                <i class="fas fa-bullhorn"></i>
                <span>Manage Announcements</span>
            </a>
        </nav>
        <a href="../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <main class="main-content">
        <h1 class="dashboard-title">Admin Dashboard</h1>

        <div class="dashboard-content">
            <section class="calendar-section">
                <div class="calendar-header">
                    <h2>November 2024</h2>
                    <div class="month-nav">
                        <button>←</button>
                        <button>→</button>
                    </div>
                </div>
                <div class="calendar-grid">
                    <div class="day-header">S</div>
                    <div class="day-header">M</div>
                    <div class="day-header">T</div>
                    <div class="day-header">W</div>
                    <div class="day-header">T</div>
                    <div class="day-header">F</div>
                    <div class="day-header">S</div>

                    <div class="calendar-day">27</div>
                    <div class="calendar-day">28</div>
                    <div class="calendar-day">29</div>
                    <div class="calendar-day">30</div>
                    <div class="calendar-day">31</div>
                    <div class="calendar-day">1</div>
                    <div class="calendar-day">2</div>
                    <div class="calendar-day">3</div>
                    <div class="calendar-day">4</div>
                    <div class="calendar-day">5</div>
                    <div class="calendar-day">6</div>
                    <div class="calendar-day">7</div>
                    <div class="calendar-day">8</div>
                    <div class="calendar-day">9</div>
                    <div class="calendar-day">10</div>
                    <div class="calendar-day">11</div>
                    <div class="calendar-day active">12</div>
                    <div class="calendar-day">13</div>
                    <div class="calendar-day">14</div>
                    <div class="calendar-day">15</div>
                    <div class="calendar-day">16</div>
                    <div class="calendar-day">17</div>
                    <div class="calendar-day">18</div>
                    <div class="calendar-day">19</div>
                    <div class="calendar-day">20</div>
                    <div class="calendar-day">21</div>
                    <div class="calendar-day">22</div>
                    <div class="calendar-day">23</div>
                    <div class="calendar-day">24</div>
                    <div class="calendar-day">25</div>
                    <div class="calendar-day">26</div>
                    <div class="calendar-day">27</div>
                    <div class="calendar-day">28</div>
                    <div class="calendar-day">29</div>
                    <div class="calendar-day">30</div>
                </div>
            </section>

            <section class="stats-section">
                <div class="stat-card">
                    <h3 class="stat-title">Total Reservations</h3>
                    <div class="stat-value">0</div>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Today's Events</h3>
                    <div class="stat-value highlight">0</div>
                </div>
            </section>
        </div>
    </main>

</body>

</html>