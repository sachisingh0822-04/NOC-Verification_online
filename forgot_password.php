<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Initialize variables
$show_otp_field = false;
$show_new_password = false;
$message = '';

// Generate and store OTP when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_mobile'])) {
        $mobile = $db->real_escape_string($_POST['mobile']);
        $user_id = $_SESSION['user_id'];
        
        // Check if mobile exists in contractors table for this user
        $query = "SELECT phone FROM contractors WHERE id = '$user_id' AND phone = '$mobile'";
        $result = $db->query($query);
        
        if ($result->num_rows === 0) {
            $message = "Mobile number not registered with your account";
        } else {
            // Generate 6-digit OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_mobile'] = $mobile;
            $_SESSION['otp_time'] = time();
            
            // For demo purposes, we'll show the OTP on screen
            $message = "OTP generated (for demo: $otp)";
            $show_otp_field = true;
        }
    }
    elseif (isset($_POST['verify_otp'])) {
        if (!isset($_SESSION['otp'])) {
            $message = "OTP not generated or expired";
        } else {
            $user_otp = $_POST['otp'];
            if ($user_otp == $_SESSION['otp']) {
                if (time() - $_SESSION['otp_time'] <= 300) {
                    // OTP is valid (within 5 minutes)
                    $_SESSION['otp_verified'] = true;
                    $message = "OTP verified successfully!";
                    $show_new_password = true;
                } else {
                    $message = "OTP expired";
                    unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['otp_mobile']);
                }
            } else {
                $message = "Invalid OTP";
            }
        }
    }
    elseif (isset($_POST['update_password'])) {
        if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
            $message = "OTP verification required first";
        } else {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($new_password !== $confirm_password) {
                $message = "Passwords do not match";
            } else {
                // Update password in database
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $user_id = $_SESSION['user_id'];
                $update_query = "UPDATE contractors SET password = '$hashed_password' WHERE id = '$user_id'";
                
                if ($db->query($update_query)) {
                    $message = "Password updated successfully!";
                    // Clear OTP session data
                    unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['otp_mobile'], $_SESSION['otp_verified']);
                    // Redirect after 3 seconds
                    header("Refresh:3; url=dashboard.php");
                } else {
                    $message = "Error updating password: " . $db->error;
                }
            }
        }
    }
}

// Pre-fill mobile number if available in database
$user_id = $_SESSION['user_id'];
$user_mobile = '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { 
            max-width: 500px; 
            margin: 50px auto; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
        }
        .card-header { 
            background-color: #0d6efd; 
            color: white; 
        }
        .mobile-hint {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 5px;
        }
        input[type="tel"] {
            font-family: monospace;
            letter-spacing: 1px;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Forgot Password</h4>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert <?= strpos($message, 'success') !== false ? 'alert-success' : 'alert-info' ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!$show_otp_field && !$show_new_password): ?>
                    <!-- Step 1: Enter Mobile Number -->
                    <form method="POST">
                        <div class="mb-3">
                            <label for="mobile" class="form-label">Registered Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" id="mobile" name="mobile" class="form-control" 
                                   pattern="[0-9]{10}" title="10 digit mobile number" 
                                   value="<?= htmlspecialchars($user_mobile) ?>" required>
                            <div class="mobile-hint">Enter the mobile number registered in your contractor account</div>
                        </div>
                        <button type="submit" name="submit_mobile" class="btn btn-primary w-100">Send OTP</button>
                    </form>
                <?php endif; ?>
                
                <?php if ($show_otp_field && !$show_new_password): ?>
                    <!-- Step 2: Verify OTP -->
                    <form method="POST">
                        <div class="mb-3">
                            <label for="otp" class="form-label">Enter OTP</label>
                            <input type="text" class="form-control" id="otp" name="otp" required 
                                   pattern="[0-9]{6}" title="6 digit OTP">
                        </div>
                        <button type="submit" name="verify_otp" class="btn btn-primary w-100">Verify OTP</button>
                    </form>
                <?php endif; ?>
                
                <?php if ($show_new_password): ?>
                    <!-- Step 3: Set New Password -->
                    <form method="POST">
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required 
                                   minlength="8" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                                   title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-primary w-100">Update Password</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="card-footer text-center">
                <a href="index.php" class="text-decoration-none">Back to login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Client-side password confirmation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (newPassword && confirmPassword) {
                if (newPassword.value !== confirmPassword.value) {
                    alert('Passwords do not match!');
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>