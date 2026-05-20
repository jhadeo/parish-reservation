class Calendar {
    constructor() {
        // Get current date in local timezone, set to midnight
        const now = new Date();
        this.currentDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        this.selectedDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        this.events = [];

        // Event type configurations
        this.eventTypes = {
            'Mass': { color: '#2563eb' },
            'Wedding': { color: '#db2777' },
            'Christening': { color: '#16a34a' },
            'Funeral Mass': { color: '#9333ea' },
            'Home Blessing': { color: '#ca8a04' }
        };

        this.statusColors = {
            'finished': '#94a3b8', // grey color for finished events
            'ongoing': '#22c55e',  // green color for ongoing events
            'reserved': '#2563eb'  // blue color for reserved events
        };


        // Fetch events first, then initialize calendar
        this.fetchEvents();
        this.startStatusUpdates();
    }

    startStatusUpdates() {
        // Update statuses every minute
        setInterval(() => this.updateEventStatuses(), 60000);
        // Initial update
        this.updateEventStatuses();
    }


    async updateEventStatuses() {
        try {
            const response = await fetch('auto-update-status.php');
            if (response.ok) {
                // Refresh events after status update
                await this.fetchEvents();
            }
        } catch (error) {
            console.error('Error updating event statuses:', error);
        }
    }

    getEventColor(event) {
        // Return status color for finished events, otherwise use event type color
        return event.status === 'finished'
            ? this.statusColors.finished
            : (this.eventTypes[event.type]?.color || '#888888');
    }

    createEventIndicator(event) {
        const eventColor = this.getEventColor(event);
        return `
            <div class="event-indicator" style="background-color: ${eventColor}">
                <span class="event-type">${event.type}</span>
                <span class="event-time">${event.time}</span>
                ${event.status === 'ongoing' ? '<span class="event-status">(Ongoing)</span>' : ''}
                ${event.status === 'finished' ? '<span class="event-status">(Finished)</span>' : ''}
            </div>`;
    }

    showEventDetails(events) {
        const modal = document.createElement('div');
        modal.className = 'event-modal';

        let eventsHTML = events.map(event => `
            <div class="event-info" style="border-left: 4px solid ${this.getEventColor(event)}; margin-bottom: 1rem; padding-left: 1rem;">
                <p><strong>Type:</strong> ${event.type}</p>
                <p><strong>Time:</strong> ${event.time}</p>
                <p><strong>Status:</strong> ${event.status.charAt(0).toUpperCase() + event.status.slice(1)}</p>
                <p><strong>Attendees:</strong> ${event.attendees}</p>
                <p><strong>Details:</strong> ${event.details}</p>
                <p><strong>Down Payment:</strong> ${event.payment}</p>
            </div>
        `).join('');

        modal.innerHTML = `
            <div class="modal-content">
                <h2>Events for ${this.formatDateForDisplay(this.selectedDate)}</h2>
                ${eventsHTML}
                <button onclick="this.parentElement.parentElement.remove()">Close</button>
            </div>
        `;
        document.body.appendChild(modal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
    }

    async fetchEvents() {
        try {
            console.log('Fetching events...');
            const response = await fetch('get-events.php');

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            this.events = await response.json();
            console.log('Events loaded:', this.events);

            this.initializeCalendar();
            this.attachEventListeners();
            this.updateStats();
        } catch (error) {
            console.error('Error fetching events:', error);
        }
    }

    getEventsForDate(dateString) {
        return this.events.filter(event => event.date === dateString) || [];
    }

    initializeCalendar() {
        this.updateCalendar();
    }

    attachEventListeners() {
        // Navigation buttons
        document.querySelector('.month-nav button:first-child')
            .addEventListener('click', () => this.previousMonth());

        document.querySelector('.month-nav button:last-child')
            .addEventListener('click', () => this.nextMonth());

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') this.previousMonth();
            if (e.key === 'ArrowRight') this.nextMonth();
        });
    }

    updateCalendar() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();
        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Update month display
        const monthDisplay = document.querySelector('.calendar-header h2');
        monthDisplay.textContent = `${monthNames[month]} ${year}`;

        // Calculate calendar days
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const totalDays = lastDay.getDate();
        const firstDayIndex = firstDay.getDay();

        // Generate calendar HTML
        const calendarGrid = document.querySelector('.calendar-grid');
        let calendarHTML = this.createDayHeaders();

        // Previous month days
        for (let i = firstDayIndex - 1; i >= 0; i--) {
            const prevMonthDays = new Date(year, month, 0).getDate();
            const day = prevMonthDays - i;
            calendarHTML += `<div class="calendar-day different-month">${day}</div>`;
        }

        // Current month days
        for (let day = 1; day <= totalDays; day++) {
            const date = new Date(year, month, day);
            const dateString = this.formatDate(date);
            const eventsForDay = this.getEventsForDate(dateString);

            const classes = [
                'calendar-day',
                this.isSameDate(date, this.selectedDate) ? 'active' : '',
                eventsForDay.length > 0 ? 'has-events' : '',
                this.isSameDate(date, new Date()) ? 'today' : ''
            ].filter(Boolean).join(' ');

            let dayHTML = `
                <div class="${classes}" 
                     data-date="${dateString}"
                     onclick="calendar.selectDate('${dateString}')">
                    <span class="day-number">${day}</span>`;

            // Add event indicators for all events this day (limit to 3 visible events)
            eventsForDay.slice(0, 3).forEach(event => {
                const eventColor = this.eventTypes[event.type]?.color || '#888888';
                dayHTML += `
                    <div class="event-indicator" style="background-color: ${eventColor}">
                        <span class="event-type">${event.type}</span>
                        <span class="event-time">${event.time}</span>
                    </div>`;
            });

            // If there are more events, add a "+X more" indicator
            if (eventsForDay.length > 3) {
                dayHTML += `
                    <div class="more-events">
                        +${eventsForDay.length - 3} more
                    </div>`;
            }

            dayHTML += `</div>`;
            calendarHTML += dayHTML;
        }

        // Next month days
        const remainingDays = 42 - (firstDayIndex + totalDays);
        for (let day = 1; day <= remainingDays; day++) {
            calendarHTML += `<div class="calendar-day different-month">${day}</div>`;
        }

        calendarGrid.innerHTML = calendarHTML;
    }

    updateStats() {
        // Update total events
        const totalEvents = this.events.length;
        document.querySelector('.stat-value').textContent = totalEvents;

        // Update today's events (using local date)
        const today = new Date();
        const todayString = this.formatDate(today);
        const todayEvents = this.getEventsForDate(todayString).length;

        document.querySelector('.stat-value.highlight').textContent =
            todayEvents || '0';
    }

    selectDate(dateString) {
        this.selectedDate = new Date(dateString);
        const eventsForDay = this.getEventsForDate(dateString);

        if (eventsForDay.length > 0) {
            this.showEventDetails(eventsForDay);
        }

        this.updateCalendar();
    }

    showEventDetails(events) {
        const modal = document.createElement('div');
        modal.className = 'event-modal';

        let eventsHTML = events.map(event => `
            <div class="event-info" style="border-left: 4px solid ${this.getEventColor(event)}; margin-bottom: 1rem; padding-left: 1rem;">
                <p><strong>Type:</strong> ${event.type}</p>
                <p><strong>Time:</strong> ${event.time}</p>
                <p><strong>Status:</strong> ${event.status.charAt(0).toUpperCase() + event.status.slice(1)}</p>
                <p><strong>Attendees:</strong> ${event.attendees}</p>
                <p><strong>Details:</strong> ${event.details}</p>
                <p><strong>Payment:</strong> ${event.payment}</p>
            </div>
        `).join('');

        modal.innerHTML = `
            <div class="modal-content">
                <h2>Events for ${this.formatDateForDisplay(this.selectedDate)}</h2>
                ${eventsHTML}
                <button onclick="this.parentElement.parentElement.remove()">Close</button>
            </div>
        `;
        document.body.appendChild(modal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
    }

    createModal(events) {
        const modal = document.createElement('div');
        modal.className = 'event-modal';

        let eventsHTML = events.map(event => `
            <div class="event-info" style="border-left: 4px solid ${this.eventTypes[event.type]?.color || '#888888'}; margin-bottom: 1rem; padding-left: 1rem;">
                <p><strong>Type:</strong> ${event.type}</p>
                <p><strong>Time:</strong> ${event.time}</p>
                <p><strong>Attendees:</strong> ${event.attendees}</p>
                <p><strong>Details:</strong> ${event.details}</p>
                <p><strong>Down Payment:</strong> ${event.payment}</p>
            </div>
        `).join('');

        modal.innerHTML = `
            <div class="modal-content">
                <h2>Events for ${this.formatDateForDisplay(this.selectedDate)}</h2>
                ${eventsHTML}
                <button onclick="this.parentElement.parentElement.remove()">Close</button>
            </div>
        `;
        return modal;
    }

    formatDate(date) {
        // Format date in YYYY-MM-DD format in local timezone
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    formatDateForDisplay(date) {
        return date.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    isSameDate(date1, date2) {
        return this.formatDate(date1) === this.formatDate(date2);
    }

    previousMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() - 1);
        this.updateCalendar();
    }

    nextMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() + 1);
        this.updateCalendar();
    }

    createDayHeaders() {
        const days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        return days.map(day =>
            `<div class="day-header">${day}</div>`
        ).join('');
    }
}

// Initialize calendar when document is ready
document.addEventListener('DOMContentLoaded', () => {
    window.calendar = new Calendar();
});