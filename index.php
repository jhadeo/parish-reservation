<?php
// At the top of index.php
require_once 'connect.php';

// Rest of the index.php content remains the same
class AnnouncementManager
{
    private $conn;

    public function __construct($connection)
    {
        $this->conn = $connection;
    }
    public function getAnnouncements($includeArchived = false)
    {
        $sql = "SELECT * FROM announcements";
        if (!$includeArchived) {
            $sql .= " WHERE visible = 1";
        }
        $sql .= " ORDER BY created_at DESC";

        $result = $this->conn->query($sql);
        $announcements = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $announcements[] = $row;
            }
        } else {
            error_log("Error fetching announcements: " . $this->conn->error);
        }

        return $announcements;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ina ng Laging Saklolo Parish</title>
    <link rel="stylesheet" href="stylesheet.css">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-content">
            <a href="#" class="nav-logo">
                <img src="assets\parishlogo.png" alt="Parish Logo">
                <span>Ina ng Laging Saklolo Parish</span>
            </a>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#schedule">Mass Schedule</a>
                <a href="#announcements">Announcements</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->

    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Welcome to Ina ng Laging Saklolo Parish</h1>
            <p>A place of worship, community, and spiritual growth</p>
            <a href="login.php" class="cta-button">Sign In</a>
            <a href="register/register.php" class="cta-button">Sign Up</a>
        </div>
    </section>

    <!-- Mass Schedule Section -->
    <section class="mass-schedule" id="schedule">
        <div class="section-title">
            <h2>Mass Schedule</h2>
        </div>
        <div class="schedule-grid">
            <div class="schedule-card">
                <h3>Weekday Masses</h3>
                <p>Monday - Friday</p>
                <p>6:00 AM</p>
                <p>6:00 PM</p>
            </div>
            <div class="schedule-card">
                <h3>Saturday Masses</h3>
                <p>6:00 AM</p>
                <p>6:00 PM (Anticipated Mass)</p>
            </div>
            <div class="schedule-card">
                <h3>Sunday Masses</h3>
                <p>6:00 AM</p>
                <p>7:30 AM</p>
                <p>9:00 AM</p>
                <p>4:30 PM</p>
                <p>6:00 PM</p>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    <section class="announcements" id="announcements">
        <div class="section-title">
            <h2>Parish Announcements</h2>
        </div>
        <div class="announcement-grid">
            <?php

            // Create AnnouncementManager
            $announcementManager = new AnnouncementManager($conn);

            // Get announcements
            $announcements = $announcementManager->getAnnouncements();

            // Display announcements
            foreach ($announcements as $announcement) {
                // Format the date
                $formattedDate = date('F d, Y', strtotime($announcement['created_at']));
            ?>
                <div class="announcement-card">
                    <p class="announcement-date"><?php echo htmlspecialchars($formattedDate); ?></p>
                    <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                    <p><?php echo htmlspecialchars($announcement['content']); ?></p>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-content">
            <h2>About Our Parish</h2>
            <p>Ina ng Laging Saklolo Parish has been serving the community since its establishment. Our parish is dedicated to spreading the message of Christ's love and providing spiritual guidance to all faithful.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="section-title">
            <h2>Contact Us</h2>
        </div>
        <div class="contact-grid">
            <div class="contact-info">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Address</h3>
                <p>123 Parish Street</p>
                <p>Barangay Example, City</p>
            </div>
            <div class="contact-info">
                <i class="fas fa-phone"></i>
                <h3>Phone</h3>
                <p>+63 123 456 7890</p>
                <p>+63 123 456 7891</p>
            </div>
            <div class="contact-info">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>
                <p>parish@example.com</p>
                <p>info@example.com</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Ina ng Laging Saklolo Parish. All rights reserved.</p>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </footer>
</body>

</html>