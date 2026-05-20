document.addEventListener('DOMContentLoaded', function() {
    // Edit button click handlers
    const editButtons = document.querySelectorAll('.edit-btn');
    const editModal = document.getElementById('editAnnouncementModal');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Get the announcement card
            const announcementCard = this.closest('.announcement-card');
            
            // Extract current values
            const title = announcementCard.querySelector('.announcement-header h3').textContent;
            const excerpt = announcementCard.querySelector('.announcement-excerpt').textContent;
            
            // Populate edit modal
            document.getElementById('edit_announcement_title').value = title;
            document.getElementById('edit_announcement_content').value = excerpt;
            
            // Show modal
            editModal.classList.add('show');
        });
    });

    // Visibility toggle handlers
    const visibilityToggles = document.querySelectorAll('.visibility-toggle input');
    
    visibilityToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const announcementCard = this.closest('.announcement-card');
            // You can add logic here to update the visibility status
            console.log('Visibility changed:', this.checked ? 'Visible' : 'Archived');
        });
    });

    // Close modal function
    window.closeEditModal = function() {
        const editModal = document.getElementById('editAnnouncementModal');
        editModal.classList.remove('show');
    }

    // Edit form submission
    const editForm = document.getElementById('edit-announcement-form');
    editForm.addEventListener('submit', function(event) {
        event.preventDefault();
        
        // Collect form data
        const title = document.getElementById('edit_announcement_title').value;
        const content = document.getElementById('edit_announcement_content').value;
        const visibilityOptions = document.querySelectorAll('input[name="edit_announcement_visibility"]');
        
        let visibility;
        for (const option of visibilityOptions) {
            if (option.checked) {
                visibility = option.value;
                break;
            }
        }

        // Log or send data (you'll replace this with actual submission logic)
        console.log('Updated Announcement:', {
            title,
            content,
            visibility
        });

        // Close modal
        closeEditModal();
    });
});