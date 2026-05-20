<?php
require_once '../../connect.php';
require_once 'announcements-backend.php';


$announcementManager = new AnnouncementManager($conn);
$announcements = $announcementManager->getAnnouncements();
$archivedAnnouncements = $announcementManager->getArchived();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Announcements Management</title>
    <link rel="stylesheet" href="announcements.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../../assets/parishlogo.png" alt="Church Logo" class="logo">
        </div>
        <nav>
            <a href="../dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="../admin-manage.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Manage Reservations</span>
            </a>
            <a href="../reports/reports.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>Reports</span>
            </a>
            <a href="../profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="../announcements/announcements.php" class="menu-item">
                <i class="fas fa-bullhorn"></i>
                <span>Manage Announcements</span>
            </a>
        </nav>
        <a href="../../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <main class="main-content">
        <h1 class="dashboard-title">Announcements Management</h1>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

        <div class="announcement-content">
            <div class="announcement-form-container">
                <h2>Create New Announcement</h2>
                <form method="POST" action="announcements-backend.php">
                    <div class="form-group">
                        <label for="announcement_title">Announcement Title</label>
                        <input type="text" id="announcement_title" name="announcement_title" required>
                    </div>
                    <div class="form-group">
                        <label for="announcement_content">Announcement Content</label>
                        <textarea id="announcement_content" name="announcement_content" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="announcement_visibility" checked>
                            Make Announcement Visible
                        </label>
                    </div>
                    <button type="submit" name="create_announcement" class="submit-btn">Create Announcement</button>
                </form>
            </div>

            <div class="existing-announcements-container">
                <h2>Existing Announcements</h2>
                <div class="announcements-list">
                    <?php if (empty($announcements)): ?>
                        <p>No announcements at the moment.</p>
                    <?php else: ?>
                        <?php foreach ($announcements as $announcement): ?>
                            <div class="announcement-card">
                                <div class="announcement-header">
                                    <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                                    <div class="visibility-toggle">
                                        <input type="checkbox"
                                            data-id="<?php echo $announcement['anc_id']; ?>"
                                            <?php echo $announcement['visible'] ? 'checked' : ''; ?>>
                                        <span>Visible</span>
                                    </div>
                                    <button class="edit-btn" data-id="<?php echo $announcement['anc_id']; ?>">
                                        Edit
                                    </button>
                                </div>
                                <div class="announcement-excerpt">
                                    <?php echo htmlspecialchars($announcement['content']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div id="archived-announcements" class="existing-announcements-container">
                <h2>Archived Announcements</h2>
                <div class="announcements-list">
                    <?php if (count($archivedAnnouncements) > 0): ?>
                        <?php foreach ($archivedAnnouncements as $announcement): ?>
                            <div class="announcement-card">
                                <h3><?= htmlspecialchars($announcement['title']) ?></h3>
                                <p><?= htmlspecialchars($announcement['content']) ?></p>
                                <input type="checkbox" class="visibility-toggle"
                                    data-id="<?= $announcement['anc_id'] ?>"
                                    <?= $announcement['visible'] ? 'checked' : '' ?>>
                                <!-- Add Edit/Delete Buttons -->
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No archived announcements.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Edit Announcement Modal -->
        <div id="editAnnouncementModal" class="modal">
            <div class="modal-content">
                <h2>Edit Announcement</h2>
                <form id="edit-announcement-form" method="POST" action="announcements-backend.php">
                    <input type="hidden" id="edit_announcement_id" name="announcement_id">
                    <div class="form-group">
                        <label for="edit_announcement_title">Title</label>
                        <input type="text" id="edit_announcement_title" name="edit_announcement_title" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_announcement_content">Content</label>
                        <textarea id="edit_announcement_content" name="edit_announcement_content" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="edit_announcement_visibility" id="edit_announcement_visibility">
                            Make Announcement Visible
                        </label>
                    </div>
                    <button type="submit" name="update_announcement" class="submit-btn">Update Announcement</button>
                    <button type="button" onclick="closeEditModal()" class="close-btn">Cancel</button>
                </form>
            </div>
        </div>
    </main>

    <script src="announcements.js"></script>
</body>

</html>