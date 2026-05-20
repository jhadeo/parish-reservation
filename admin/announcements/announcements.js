document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-btn');
    const editModal = document.getElementById('editAnnouncementModal');
    const editForm = document.getElementById('edit-announcement-form');
    const archivedSection = document.getElementById('archived-announcements .announcements-list');

    // Edit button click handlers
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            editForm.reset();

            const announcementCard = this.closest('.announcement-card');
            const title = announcementCard.querySelector('.announcement-header h3').textContent;
            const content = announcementCard.querySelector('.announcement-excerpt').textContent;
            const announcementId = this.getAttribute('data-id');
            const visibilityToggle = announcementCard.querySelector('.visibility-toggle input');

            document.getElementById('edit_announcement_id').value = announcementId;
            document.getElementById('edit_announcement_title').value = title.trim();
            document.getElementById('edit_announcement_content').value = content.trim();
            document.getElementById('edit_announcement_visibility').checked = visibilityToggle.checked;

            editModal.classList.add('show');
        });
    });

    // Visibility toggle handlers
    const visibilityToggles = document.querySelectorAll('.visibility-toggle input');

    visibilityToggles.forEach(toggle => {
        toggle.addEventListener('change', function () {
            const announcementId = this.getAttribute('data-id');
            const isVisible = this.checked ? 1 : 0;

            fetch('update_visibility.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `announcement_id=${announcementId}&visible=${isVisible}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const announcementCard = this.closest('.announcement-card');
                        if (isVisible) {
                            document.querySelector('.active-announcements .announcements-list').appendChild(announcementCard);
                        } else {
                            archivedSection.appendChild(announcementCard);
                        }
                    } else {
                        this.checked = !this.checked;
                        alert(data.message || 'Failed to update announcement visibility');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.checked = !this.checked;
                    alert('An error occurred while updating visibility');
                });
        });
    });

    // Close modal function
    window.closeEditModal = function () {
        editModal.classList.remove('show');
    }
});
