<?php
session_start();
require_once '../../connect.php';

class AnnouncementManager
{
    private $conn;

    public function __construct($connection)
    {
        $this->conn = $connection;
    }

    public function createAnnouncement($title, $content, $visible = 1)
    {
        $sql = "INSERT INTO announcements (title, content, created_at, visible) 
                VALUES (?, ?, NOW(), ?)";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssi", $title, $content, $visible);
            $stmt->execute();
            return $stmt->insert_id;
        } catch (Exception $e) {
            error_log("Error creating announcement: " . $e->getMessage());
            return false;
        }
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

    public function getArchived()
    {
        $sql = "SELECT * FROM announcements WHERE visible = 0 ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        $announcements = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $announcements[] = $row;
            }
        } else {
            error_log("Error fetching archived announcements: " . $this->conn->error);
        }

        return $announcements;
    }

    public function updateAnnouncement($id, $title, $content, $visible)
    {
        $sql = "UPDATE announcements 
                SET title = ?, content = ?, visible = ? 
                WHERE anc_id = ?";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssii", $title, $content, $visible, $id);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error updating announcement: " . $e->getMessage());
            return false;
        }
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $announcementManager = new AnnouncementManager($conn);

    // Create announcement
    if (isset($_POST['create_announcement'])) {
        $title = $_POST['announcement_title'];
        $content = $_POST['announcement_content'];
        $visible = isset($_POST['announcement_visibility']) ? 1 : 0;

        $result = $announcementManager->createAnnouncement($title, $content, $visible);

        if ($result) {
            $_SESSION['message'] = "Announcement created successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to create announcement.";
            $_SESSION['message_type'] = "error";
        }
    }

    // Update announcement
    if (isset($_POST['update_announcement'])) {
        $id = $_POST['announcement_id'];
        $title = $_POST['edit_announcement_title'];
        $content = $_POST['edit_announcement_content'];
        $visible = isset($_POST['edit_announcement_visibility']) ? 1 : 0;

        $result = $announcementManager->updateAnnouncement($id, $title, $content, $visible);

        if ($result) {
            $_SESSION['message'] = "Announcement updated successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to update announcement.";
            $_SESSION['message_type'] = "error";
        }
    }

    // Redirect to avoid form resubmission
    header("Location: announcements.php");
    exit();
}

// Fetch announcements to display
$announcementManager = new AnnouncementManager($conn);
$announcements = $announcementManager->getAnnouncements();
