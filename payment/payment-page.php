<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if not logged in
    header("Location: ../login.php");
    exit;
}
$fullName = $_SESSION['fullName'];
$dp = $_SESSION['dp_amount'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing</title>
    <link rel="stylesheet" href="payment-page.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../assets/parishlogo.png" alt="Church Logo" class="logo">
        </div>
        <nav>
            <a href="#" class="menu-item">
                <i class="fas fa-bookmark"></i>
                <span>Book Services</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Reservations</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>Payments</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </nav>
        <a href="../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <div class="main-content">
        <h1 class="payment-title">Payment Processing</h1>
        <p class="payment-subtitle">Please complete your payment details</p>

        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-input" id="fullName" placeholder="Enter your full name" value ="<?php echo htmlspecialchars($fullName); ?>"disabled>
        </div>

        <div class="form-group">
            <label class="form-label">Amount to Pay</label>
            <input type="number" class="form-input" id="amount" placeholder="Enter amount" value ="<?php echo htmlspecialchars($dp); ?>"disabled>
        </div>

        <div class="form-group">
            <label class="form-label">Payment Method</label>
            <div class="payment-methods">
                <div class="payment-method" onclick="selectPaymentMethod('gcash')">
                    <img src="../assets/GCash_logo.png" alt="GCash Logo">
                    <div>GCash</div>
                </div>
                <div class="payment-method" onclick="selectPaymentMethod('paymaya')">
                    <img src="../assets/maya-logo.jpg" alt="PayMaya Logo">
                    <div>PayMaya</div>
                </div>
            </div>
        </div>

        <button class="custom-button" onclick="showConfirmation()">Process Payment</button>
    </div>

    <!-- Payment Confirmation Modal -->
    <div class="modal" id="confirmationModal">
        <div class="modal-content">
            <h2 class="modal-title">Confirm Payment</h2>
            <p id="confirmationDetails"></p>
            <div class="modal-buttons">
                <button class="modal-button confirm-button" onclick="confirmPayment()">Confirm</button>
                <button class="modal-button cancel-button" onclick="hideConfirmation()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-modal-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="success-title">Payment Successful!</h2>
            <p class="success-message">Your payment has been processed successfully.</p>
            <div class="reference-number" id="referenceNumber"></div>
            <p class="success-message">Please keep this reference number for your records.</p>
            <form id="hiddenForm" action="../reservations/reserve_event.php" method="POST" style="display:none;">
                <input type="hidden" name="selectedPaymentType" id="selectedPaymentType">
            </form>
            <button class="success-button" onclick="closeSuccessModal()">Done</button>
            
        </div>
    </div>
    <script src="payment-page.js"></script>
</body>

</html>