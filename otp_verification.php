<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Generate and store OTP when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_otp'])) {
    $mobile = $_POST['mobile'];
    
    // Check if mobile exists in database (mock check)
    $valid_mobiles = ['9876543210', '1234567890']; // Replace with your DB check
    if (!in_array($mobile, $valid_mobiles)) {
        $_SESSION['error'] = "Mobile number not registered";
        header("Location: otp_verification.php");
        exit();
    }
    
    // Generate 6-digit OTP
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_mobile'] = $mobile;
    $_SESSION['otp_time'] = time();
    
    $_SESSION['success'] = "OTP generated (for demo: $otp)"; // Show OTP on screen for demo
    header("Location: otp_verification.php");
    exit();
}

// Verify OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    if (!isset($_SESSION['otp'])) {
        $_SESSION['error'] = "OTP not generated or expired";
        header("Location: otp_verification.php");
        exit();
    }
    
    $user_otp = $_POST['otp'];
    if ($user_otp == $_SESSION['otp']) {
        // OTP is valid (within 5 minutes)
        if (time() - $_SESSION['otp_time'] <= 300) { // 300 seconds = 5 minutes
            $_SESSION['mobile_verified'] = true;
            $_SESSION['success'] = "Mobile number verified successfully!";
            unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['otp_mobile']);
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "OTP expired";
            unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['otp_mobile']);
            header("Location: otp_verification.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Invalid OTP";
        header("Location: otp_verification.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <style>
    /* OTP specific styles */
.otp-display {
    font-size: 1.5rem;
    letter-spacing: 1rem;
    text-align: center;
    margin: 20px 0;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    margin-left: 10px;
}

.btn-secondary:hover {
    background-color: #5a6268;
    color: white;
}
</style>
</head>
<body class="theme-default">
    <!-- Include your header/navbar -->
    
    <div class="container my-5">
        <div class="form-container">
            <div class="form-header">
                MOBILE VERIFICATION
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!isset($_SESSION['otp'])): ?>
                <!-- Step 1: Enter Mobile Number -->
                <form action="otp_verification.php" method="POST">
                    <div class="form-group">
                        <label for="mobile">Registered Mobile Number <span class="required">*</span></label>
                        <input type="tel" id="mobile" name="mobile" class="form-control" 
                               pattern="[0-9]{10}" title="10 digit mobile number" required>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" name="send_otp" class="submit-button">Send OTP</button>
                    </div>
                </form>
            <?php else: ?>
                <!-- Step 2: Enter OTP -->
                <form action="otp_verification.php" method="POST">
                    <div class="form-group">
                        <label for="otp">Enter OTP Sent to <?= substr($_SESSION['otp_mobile'], 0, 3) ?>****<?= substr($_SESSION['otp_mobile'], 7) ?></label>
                        <input type="tel" id="otp" name="otp" class="form-control" 
                               pattern="[0-9]{6}" title="6 digit OTP" required>
                        <small class="text-muted">OTP is valid for 5 minutes</small>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" name="verify_otp" class="submit-button">Verify OTP</button>
                        <a href="otp_verification.php" class="btn btn-secondary">Change Number</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Include your footer -->
</body>
</html>