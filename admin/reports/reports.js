// Add event listeners for filters
document.getElementById('searchInput').addEventListener('input', updateTable);
document.getElementById('eventTypeFilter').addEventListener('change', updateTable);
document.getElementById('paymentStatusFilter').addEventListener('change', updateTable);

// Function to update table based on filters
function updateTable() {
    const search = document.getElementById('searchInput').value;
    const eventType = document.getElementById('eventTypeFilter').value;
    const paymentStatus = document.getElementById('paymentStatusFilter').value;

    fetch(`reports.php?action=search&search=${encodeURIComponent(search)}&eventType=${encodeURIComponent(eventType)}&paymentStatus=${encodeURIComponent(paymentStatus)}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('customerTableBody');
            tbody.innerHTML = '';

            data.forEach(reservation => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${reservation.customer_name}</td>
                    <td>${reservation.eventName}</td>
                    <td>${new Date(reservation.eventDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</td>
                    <td>₱${parseFloat(reservation.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td>₱${parseFloat(reservation.amount_paid).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td><span class="payment-status status-${reservation.payment_status.toLowerCase().replace(' ', '-')}">${reservation.payment_status}</span></td>
                `;
                tbody.appendChild(tr);
            });

            // Update stats
            updateStats();
        });
}

// Function to update statistics
function updateStats() {
    fetch('reports.php?action=stats')
        .then(response => response.json())
        .then(stats => {
            document.querySelector('.stats-grid .stat-card:nth-child(1) .value').textContent = stats.total;
            document.querySelector('.stats-grid .stat-card:nth-child(2) .value').textContent = stats.fully_paid;
            document.querySelector('.stats-grid .stat-card:nth-child(3) .value').textContent = stats.with_downpayment;
            document.querySelector('.stats-grid .stat-card:nth-child(4) .value').textContent = stats.pending;
        });
}

// Function to download report
function downloadReport() {
    const table = document.querySelector('.customer-table');
    const rows = Array.from(table.querySelectorAll('tr'));

    let csv = [];
    rows.forEach(row => {
        const cells = Array.from(row.querySelectorAll('th, td'));
        const csvRow = cells.map(cell => {
            // Get the text content and trim whitespace
            let text = cell.textContent.trim();

            // Check for <span> or other child elements and use their text if present
            const span = cell.querySelector('span');
            if (span) {
                text = span.textContent.trim();
            }

            // Escape any double quotes for CSV compatibility
            return `"${text.replace(/"/g, '""')}"`;
        });
        csv.push(csvRow.join(','));
    });

    // Join rows and create a CSV string
    const csvContent = csv.join('\n');

    // Add a UTF-8 BOM for encoding compatibility
    const blob = new Blob(["\ufeff" + csvContent], { type: 'text/csv;charset=utf-8;' });

    // Create a download link
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.setAttribute('download', `payment_report_${new Date().toISOString().split('T')[0]}.csv`);
    link.click();
}


