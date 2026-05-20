function openEventStatusModal(reservationId) {
    const modal = document.getElementById("event-status-modal");
    if (modal) {
        modal.dataset.reservationId = reservationId;
        modal.style.display = "flex";
    } else {
        console.error("Event status modal not found!");
    }
}

function closeEventStatusModal() {
    const modal = document.getElementById("event-status-modal");
    if (modal) {
        modal.style.display = "none";
    } else {
        console.error("Event status modal not found!");
    }
}

function openPaymentStatusModal(reservationId) {
    const modal = document.getElementById("payment-status-modal");
    if (modal) {
        modal.dataset.reservationId = reservationId;
        modal.style.display = "flex";
    } else {
        console.error("Payment status modal not found!");
    }
}

function closePaymentStatusModal() {
    const modal = document.getElementById("payment-status-modal");
    if (modal) {
        modal.style.display = "none";
    } else {
        console.error("Payment status modal not found!");
    }
}

function updateEventStatus() {
    const modal = document.getElementById("event-status-modal");
    if (!modal) {
        console.error("Event status modal not found!");
        return;
    }

    const reservationId = modal.dataset.reservationId;
    const selectedStatus = document.querySelector('input[name="event-status"]:checked')?.value;

    if (!selectedStatus) {
        alert('Please select a status');
        return;
    }

    fetch('update-status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `reservationId=${reservationId}&type=event&status=${encodeURIComponent(selectedStatus)}`
    })
        .then(response => response.text())
        .then(text => {
            // Try to parse the response as JSON, removing any extra whitespace
            const cleanText = text.trim();
            try {
                const data = JSON.parse(cleanText);
                if (data.success) {
                    const statusElement = document.getElementById(`event-status-${reservationId}`);
                    if (statusElement) {
                        statusElement.textContent = selectedStatus;
                    }
                    closeEventStatusModal();
                    // Optionally refresh the page to show updated data
                    window.location.reload();
                } else {
                    throw new Error(data.message || 'Failed to update status');
                }
            } catch (parseError) {
                console.error('Response parsing error:', parseError);
                console.error('Raw response:', text);
                throw new Error('Invalid server response');
            }
        })
        .catch(error => {
            console.error('Error updating event status:', error);
            alert('Failed to update status: ' + error.message);
        });
}

function updatePaymentStatus() {
    const modal = document.getElementById("payment-status-modal");
    if (!modal) {
        console.error("Payment status modal not found!");
        return;
    }

    const reservationId = modal.dataset.reservationId;
    const selectedStatus = document.querySelector('input[name="payment-status"]:checked')?.value;

    if (!selectedStatus) {
        alert('Please select a payment status');
        return;
    }

    fetch('update-status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `reservationId=${reservationId}&type=payment&status=${encodeURIComponent(selectedStatus)}`
    })
        .then(response => response.text())
        .then(text => {
            // Try to parse the response as JSON, removing any extra whitespace
            const cleanText = text.trim();
            try {
                const data = JSON.parse(cleanText);
                if (data.success) {
                    const statusElement = document.getElementById(`payment-status-${reservationId}`);
                    if (statusElement) {
                        statusElement.textContent = selectedStatus;
                    }
                    closePaymentStatusModal();
                    // Optionally refresh the page to show updated data
                    window.location.reload();
                } else {
                    throw new Error(data.message || 'Failed to update status');
                }
            } catch (parseError) {
                console.error('Response parsing error:', parseError);
                console.error('Raw response:', text);
                throw new Error('Invalid server response');
            }
        })
        .catch(error => {
            console.error('Error updating payment status:', error);
            alert('Failed to update status: ' + error.message);
        });
}

function updatePaymentStatus() {
    const modal = document.getElementById("payment-status-modal");
    if (!modal) {
        console.error("Payment status modal not found!");
        return;
    }

    const reservationId = modal.dataset.reservationId;
    const selectedStatus = document.querySelector('input[name="payment-status"]:checked')?.value;

    if (!selectedStatus) {
        alert('Please select a payment status');
        return;
    }

    fetch('update-status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `reservationId=${reservationId}&type=payment&status=${encodeURIComponent(selectedStatus)}`
    })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    try {
                        const errData = JSON.parse(text);
                        throw new Error(errData.message || 'Unknown server error');
                    } catch (e) {
                        throw new Error(text || 'Server error occurred');
                    }
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const statusElement = document.getElementById(`payment-status-${reservationId}`);
                if (statusElement) {
                    statusElement.textContent = selectedStatus;
                }
                closePaymentStatusModal();
                // Optionally refresh the page to show updated data
                window.location.reload();
            } else {
                throw new Error(data.message || 'Failed to update status');
            }
        })
        .catch(error => {
            console.error('Error updating payment status:', error);
            alert('Failed to update status: ' + error.message);
        });
}