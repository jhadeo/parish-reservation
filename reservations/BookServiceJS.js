document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('appointment-date');
    const timeInput = document.getElementById('appointment-time');
    const suggestionButtons = document.querySelectorAll('.suggestion-button');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;

    // Function to check availability and update buttons
    async function checkAvailability(selectedDate) {
        try {
            const response = await fetch('./check_availability.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `date=${selectedDate}`
            });
            
            // Log the raw response text for debugging
            const rawResponse = await response.text();
            console.log('Raw server response:', rawResponse);
            
            // Try to parse the response as JSON
            let data;
            try {
                data = JSON.parse(rawResponse);
                console.log('Parsed data:', data);
            } catch (e) {
                console.error('JSON parsing error:', e);
                return;
            }

            if (data.status === 'success') {
                // Enable all buttons first
                suggestionButtons.forEach(button => {
                    button.disabled = false;
                    button.classList.remove('disabled');
                });
                
                // Disable buttons for reserved times
                if (data.reserved_times && Array.isArray(data.reserved_times)) {
                    suggestionButtons.forEach(button => {
                        // Format the button time to match database format (HH:mm:ss)
                        const buttonTime = button.dataset.time + ':00';
                        if (data.reserved_times.includes(buttonTime)) {
                            button.disabled = true;
                            button.classList.add('disabled');
                            console.log('Disabled time:', buttonTime);
                        }
                    });
                }
            } else {
                console.error('Server returned error:', data.message);
            }
        } catch (error) {
            console.error('Error checking availability:', error);
        }
    }

    // Handle date selection
    dateInput.addEventListener('change', function() {
        console.log('Date changed to:', this.value); // Debug log
        
        const selectedDate = new Date(this.value);
        const currentDate = new Date();
        currentDate.setHours(0, 0, 0, 0);
        
        if (selectedDate < currentDate) {
            alert('Please select a future date');
            this.value = '';
            return;
        }
        
        // Clear selected time when date changes
        timeInput.value = '';
        
        // Check availability for the selected date
        checkAvailability(this.value);
    });

    // Handle time suggestion clicks
    suggestionButtons.forEach(button => {
        button.addEventListener('click', function() {
            console.log('Time button clicked:', this.dataset.time); // Debug log
            if (!this.disabled) {
                timeInput.value = this.dataset.time;
            }
        });
    });
});