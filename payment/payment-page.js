// Declare global variables
let fullname, eventId, eventDate, eventTime, attendees, notes, dpAmount;
let selectedPayment = '';
let selectedPaymentFinal = '';
let refNumber;

// Fetch data from the PHP session
fetch('session_data.php')
    .then(response => response.json())
    .then(data => {
        // Assign session data to global variables
        fullname = data.fullname || 'N/A';
        eventId = data.event_id || 'N/A';
        eventDate = data.event_date ? new Date(data.event_date) : null;
        eventName = data.event_name;
        // Check if event_time exists and parse it
        if (data.event_time) {
            // Add a dummy date (e.g., 1970-01-01) to ensure proper parsing by JavaScript
            eventTime = new Date('1970-01-01T' + data.event_time); // Add 'Z' to make it UTC
        } else {
            eventTime = null;
        }

        attendees = data.attendees || 'N/A';
        notes = data.notes || 'No notes provided';
        dpAmount = data.dp ? parseFloat(data.dp).toFixed(2) : '0.00';

        // Update HTML with session data
        document.getElementById('fullName').value = fullname;
        document.getElementById('amount').value = dpAmount;

    })
    .catch(error => console.error('Error fetching session data:', error));

function selectPaymentMethod(method) {
    selectedPayment = method;
    console.log("Selected Payment Method:", selectedPayment); 
    document.querySelectorAll('.payment-method').forEach(elem => {
        elem.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
}

function showConfirmation() {
    const name = document.getElementById('fullName').value;
    const amount = document.getElementById('amount').value;
    

    if (!name || !amount || !selectedPayment) {
        alert('Please fill in all fields and select a payment method');
        return;
    }

    const modal = document.getElementById('confirmationModal');
    const details = document.getElementById('confirmationDetails');

    // Format the event date and time
    const formattedDate = new Date(eventDate).toLocaleDateString();
    const formattedTime = eventTime ? eventTime.toLocaleTimeString() : 'N/A';

    details.innerHTML = `
        <p><strong>Name:</strong> ${name}</p>
        <p><strong>Payment Method:</strong> ${selectedPayment.toUpperCase()}</p>
        <p><strong>Event ID:</strong> ${eventName}</p>
        <p><strong>Event Date:</strong> ${formattedDate}</p>
        <p><strong>Event Time:</strong> ${formattedTime}</p>
        <p><strong>Attendees:</strong> ${attendees}</p>
        <p><strong>Notes:</strong> ${notes}</p>
        <p><strong>Deposit Amount:</strong> ₱${parseFloat(dpAmount).toFixed(2)}</p>
    `;

    modal.style.display = 'flex';
}

function hideConfirmation() {
    document.getElementById('confirmationModal').style.display = 'none';
}

function generateReferenceNumber() {
    const timestamp = Date.now().toString();
    const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    return `REF${timestamp}${random}`;
}

function confirmPayment() {
    hideConfirmation();

    // Generate reference number
    refNumber = generateReferenceNumber();
    document.getElementById('referenceNumber').textContent = refNumber;
    console.log(selectedPayment);

    // Show success modal
    document.getElementById('successModal').style.display = 'flex';
}

function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';

    console.log("Payment method before form submission:", selectedPayment);
    // Set the value of the hidden input field to the selected payment method
    document.getElementById('selectedPaymentType').value = selectedPayment;  // Set the hidden input's value
    

    const formData = new FormData(document.getElementById('hiddenForm'));
    formData.forEach((value, key) => {
        console.log(key, value);  // Check all the form data being sent
    });

    // Submit the form
    document.getElementById('hiddenForm').submit();
    
    // Optionally, redirect after sending data
    window.location.href = `../reservations/reserve_event.php?reference=${encodeURIComponent(refNumber)}&type=${encodeURIComponent(selectedPayment)}`;
}
