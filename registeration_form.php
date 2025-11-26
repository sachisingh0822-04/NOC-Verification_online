<?php
session_start();

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// CAPTCHA Generation
if (!isset($_SESSION['captcha'])) {
    $_SESSION['captcha'] = substr(md5(rand()), 0, 6); // 6-character random string
}

// Fetch states for dropdown
$states = $db->query("SELECT id, name FROM states");

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize error array
    $errors = [];
    
    // Validate all required fields
    $name = isset($_POST['name']) ? $db->real_escape_string(trim($_POST['name'])) : '';
    $gender = isset($_POST['gender']) ? $db->real_escape_string(trim($_POST['gender'])) : '';
    $email = isset($_POST['email']) ? $db->real_escape_string(trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? $db->real_escape_string(trim($_POST['phone'])) : '';
    $address = isset($_POST['address']) ? $db->real_escape_string(trim($_POST['address'])) : '';
    $username = isset($_POST['username']) ? $db->real_escape_string(trim($_POST['username'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $captcha = isset($_POST['captcha']) ? $_POST['captcha'] : '';
    
    $state_id = isset($_POST['state_id']) ? (int)$_POST['state_id'] : 0;
    $district_id = isset($_POST['district_id']) ? (int)$_POST['district_id'] : 0;
    $tehsil_id = isset($_POST['tehsil_id']) ? (int)$_POST['tehsil_id'] : 0;
    $village_id = isset($_POST['village_id']) ? (int)$_POST['village_id'] : 0;

    // Field validations
    if (empty($name)) $errors[] = "Full name is required";
    if (empty($gender)) $errors[] = "Gender is required";
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $errors[] = "Phone number must be 10 digits";
    }
    
    if (empty($address)) $errors[] = "Address is required";
    if ($state_id <= 0) $errors[] = "State is required";
    if ($district_id <= 0) $errors[] = "District is required";
    if ($tehsil_id <= 0) $errors[] = "Tehsil is required";
    if ($village_id <= 0) $errors[] = "Village is required";
    
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        $errors[] = "Username must be 4-20 characters (letters, numbers, underscore)";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Verify CAPTCHA
    if (empty($captcha) || $captcha !== $_SESSION['captcha']) {
        $errors[] = "Invalid CAPTCHA code";
    }

    // Check if username exists only if no other errors
    if (empty($errors)) {
        $checkUser = $db->query("SELECT id FROM contractors WHERE username = '$username'");
        if ($checkUser->num_rows > 0) {
            $errors[] = "Username already exists";
        }
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO contractors (name, gender, email, phone, address, state_id, district_id, tehsil_id, village_id, username, password) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssiiiiss', $name, $gender, $email, $phone, $address, $state_id, $district_id, $tehsil_id, $village_id, $username, $hashed_password);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration successful! You can now login.";
            header("Location: registration_form.php?success=1");
            exit();
        } else {
            $errors[] = "Database error: " . $db->error;
        }
    }
    
    // If there are errors, store them in session and redirect
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header("Location: registration_form.php?error=1");
        exit();
    }
    
    // Regenerate CAPTCHA after processing
    $_SESSION['captcha'] = substr(md5(rand()), 0, 6);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Form - NOC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS styles here */
        body {background-color: #d6e1ef;font-family: Arial, sans-serif;transition: all 0.3s ease;}
        .navbar {  background-color:rgb(130, 185, 239);color: white;padding: 10px;transition: all 0.3s ease;}
        .nav-logo {  height: 150px;width: 170px;margin-right: 50px;}
        .nav-logo1 {  height: 150px;width: 250px;margin-right: 1px;}
        h1, h2 {  color: navy;margin: 0;font-size: 3rem;text-align: justified;}
        h2 {  font-size: 2rem;}
        .login-card { height: 450px;width: 500px;background-color: #ffffff;border-radius: 1rem;padding: 30px;box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);}
        .font-large {font-size: 20px !important;}
        .font-small {font-size: 14px !important;}
        /* Theme styles */
        .theme-default { background-color: #d6e1ef;color: #000000;}
        .theme-default .navbar { background-color: rgb(155, 205, 255) !important;color: white;}
        .theme-default .header-bar {background-color: #1c1f22 !important;color: white !important;}
        .theme-dark .btn-primary {background-color: #333 !important;color: #fff !important;}
        .theme-high-contrast {background-color: #000000;color: #ffff00;}
        .theme-high-contrast .navbar,
        .theme-high-contrast .header-bar,
        .theme-high-contrast footer {background-color: #000000 !important;color: #ffff00 !important;border: 1px solid #ffff00;}
        .theme-high-contrast .btn-primary {background-color: #ffff00 !important;color: #000000 !important;border: 1px solid #ffff00;}
        .theme-high-contrast .form-container,
        .theme-high-contrast .captcha-container,
        .theme-high-contrast .form-control {background-color: #000000 !important;color: #ffff00 !important;border: 1px solid #ffff00;}
        .theme-high-contrast h1,
        .theme-high-contrast h2,
        .theme-high-contrast h3,
        .theme-high-contrast .form-label,
        .theme-high-contrast a {color: #ffff00 !important;}
        .theme-high-contrast input,
        .theme-high-contrast .form-container { border: 1px solid #ffff00 !important;}
        /* New Black and Grey Contrast Theme */
        .theme-black-grey {background-color: #000000;color: #e0e0e0;}
        .theme-black-grey .navbar,
        .theme-black-grey .header-bar,
        .theme-black-grey footer { background-color: #222222 !important;color: #ffffff !important;border-bottom: 2px solid #555555;}
        .theme-black-grey .btn-primary { background-color:rgb(51, 49, 49) !important;color: #ffffff !important;border: 1px solid #777777;}
        .theme-black-grey .form-container,
        .theme-black-grey .captcha-container,
        .theme-black-grey .form-control {background-color: #222222 !important;color: #e0e0e0 !important;border: 1px solid #555555;}
        .theme-black-grey h1,
        .theme-black-grey h2,
        .theme-black-grey h3,
        .theme-black-grey .form-label,
        .theme-black-grey a {color: #ffffff !important;}
        .theme-black-grey input,
        .theme-black-grey .form-container {border: 1px solid #555555 !important;}
        .theme-black-grey .accessibility-bar {background-color: #333333 !important;color: #ffffff !important; }
        .theme-black-grey .btn-font {background-color:rgb(138, 131, 131) !important;color: #ffffff !important;}
        .accessibility-bar {background-color: #343a40;color: white;padding: 8px 0;transition: all 0.3s ease;}
        .theme-high-contrast .accessibility-bar {background-color: #000 !important;color: #ffff00 !important;} 
        .btn-font {background-color:rgb(3, 48, 88);color: white;border: none;border-radius: 3px;width: 30px;height: 30px;margin-right: 5px;cursor: pointer;}
        .theme-high-contrast .btn-font {background-color: #ffff00 !important;color: #000 !important;}
        .theme-btn {width: 30px;height: 30px;border: 4px solid;margin-left: 5px;display: inline-block;cursor: pointer;}
        .btn-primary {background-color: #003366;border: none;color: white;padding: 10px;border-radius: 5px;font-weight: bold;}
        .btn-primary:hover {background-color:rgb(2, 45, 88);}
        h3 {text-align: center;margin: 20px 0;color:rgb(10, 38, 66);}
        .theme-dark h3,
        .theme-dark .form-label {color: #fff !important;}
        .form-label {font-weight: bold;}
        .img{height: 450px;width: 650px;box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);}
        .form-container {background: white;padding: 20px;border-radius: 10px;}
        .gender-group {display: flex;align-items: center;gap: 15px;flex-wrap: wrap;}
        .gender-group label:first-child {margin-right: 10px;font-weight: bold;}
        .header-bar {background-color: #1c1f22;color: white;padding: 10px 20px;transition: all 0.3s ease;}
        .header-bar .title {margin: 0 auto;font-size: 1.3rem;font-weight: bold;}
        .header-bar .btn {white-space: nowrap; }
        /* CAPTCHA Styles */
        .captcha-container {margin: 15px 0;padding: 10px;background-color: #f8f9fa;border-radius: 5px;border: 1px solid #dee2e6;}
        .captcha-image {border: 1px solid #ddd;height: 50px;background-color: #f5f5f5;display: flex;align-items: center;justify-content: center;font-family: Arial, sans-serif;font-size: 24px;letter-spacing: 3px;font-weight: bold;color: #333;padding: 5px;border-radius: 4px;}
        .captcha-refresh-btn {cursor: pointer;color: var(--govt-blue);}
        .error {color: red; font-size: 0.9em;}
        .success {color: green; font-size: 0.9em;}
        select:disabled {background-color: #f8f9fa;cursor: not-allowed;}
        /* Enhanced error styles */
.is-invalid {
    border-color: #dc3545 !important;
}

.invalid-feedback {
    display: none;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.was-validated .form-control:invalid ~ .invalid-feedback,
.form-control.is-invalid ~ .invalid-feedback {
    display: block;
}

.required-field::after {
    content: " *";
    color: #dc3545;
}

        @media (max-width: 768px) {
            .login-card {margin-top: 30px;}
            h1, h2 {font-size: 1.5rem;text-align: center;color:   #202059;}
        }
    </style>
</head>
<body class="theme-default">
    <!-- Single Accessibility Bar -->
    <div class="container-fluid accessibility-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <a href="#" id="screen-reader" style="color:white;" title="Screen Reader Access">
                        <i class="fas fa-volume-up"></i>
                        <strong style="font-size: 12px;"> SCREEN READER &nbsp; ||</strong>
                    </a>
                    
                    <button id="btn-increase" class="btn-font" title="Increase Font Size">A+</button>
                    <button id="btn-orig" class="btn-font" title="Normal Font Size">A</button>
                    <button id="btn-decrease" class="btn-font" title="Decrease Font Size">A-</button>
                    
                    <div class="social_buttons" style="float:right;">
                        <i class="fas fa-calendar"></i>
                        <span id="current-date-time"></span>
                        
                        <a class="theme-btn" id="default-color" style="background:#fff !important; color:#000 !important; border-color: #1e1e1e;" href="#" title="Default Theme"></a>
                        <a class="theme-btn" id="high-contrast" style="background:#000 !important; color:yellow !important; border-color: #d0960c;" href="#" title="High Contrast"></a>
                        <a class="theme-btn" id="black-grey" style="background:#333 !important; color:#fff !important; border-color: #999;" href="#" title="Black & Grey Contrast"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <div class="navbar d-flex justify-content-between align-items-center">
        <img src="National_Emblem_India.png" alt="Emblem" class="nav-logo"/>
        <div class="d-flex align-items-center">
            <div class="text-center">
                <h1><b>LABOUR DEPARTMENT</b></h1>
                <h2><b>A&N ADMINISTRATION</b></h2>
            </div>
        </div>
        <div>
            <img src="logo1.jpg" alt="Logo" class="nav-logo1" />
        </div>
    </div>

    <!-- ONLINE SERVICES HEADER BAR -->
    <div class="header-bar d-flex justify-content-between align-items-center">
        <div class="title">NO OBJECTION CERTIFICATE PORTAL</div>
        <a href="index.php" class="btn btn-primary">Home</a>
    </div>

    <main id="main-content">
        <div class="container my-5">
            <h3>CONTRACTOR REGISTRATION FORM</h3>
            
            <div class="form-container">
                <form action="register_process.php" method="POST" id="registrationForm">
                    <div class="row mb-3">
                        <div class="col">
                            <label for="name"><b>Full Name:</b></label>
                            <input type="text" id="name" name="name" class="form-control" required 
                                   aria-required="true" aria-describedby="nameHelp" />
                            <small id="nameHelp" class="form-text text-muted">Enter your full name as per official documents</small>
                            <div class="invalid-feedback">Please provide your full name</div>
                        </div>
                    </div>
                    <!-- Add this after the name field -->
                <fieldset class="mb-3">
                    <label for="name"><b>Gender:</b></label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required>
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                        <label class="form-check-label" for="other">Other</label>
                    </div>
                </fieldset>

                    <div class="mb-3">
                        <label for="email"><b>Email:</b></label>
                        <input type="email" name="email" class="form-control" required 
                               aria-required="true" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" title="Enter a valid email address">
                        <div class="invalid-feedback">Enter a valid email address</div>
                    </div>

                    <div class="mb-3">
                        <label for="phone"><b>Phone Number:</b></label>
                        <input type="tel" id="phone" name="phone" class="form-control" required 
                               aria-required="true" pattern="[0-9]{10}" maxlength="10" />
                        <small class="form-text text-muted">10 digit mobile number</small>
                        <div class="invalid-feedback">Enter a valid phone number</div>
                    </div>

                    <div class="mb-3">
                        <label for="address"><b>Address:</b></label>
                        <textarea id="address" name="address" class="form-control" rows="3" required
                                  aria-required="true"></textarea>
                        <div class="invalid-feedback">Enter address</div>
                    </div>

                    <!-- Location fields -->
                    <div class="mb-3">
                        <label for="state"><b>State:</b></label>
                        <select id="state" name="state_id" class="form-control" required>
                            <option value="">Select State</option>
                            <?php while ($state = $states->fetch_assoc()): ?>
                                <option value="<?= $state['id'] ?>"><?= $state['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">Please select a State.</div>
                    </div>

                    <div class="mb-3">
                        <label for="district"><b>District:</b></label>
                        <select id="district" name="district_id" class="form-control" required disabled>
                            <option value="">Select District</option>
                        </select>
                        <div class="invalid-feedback">Please select a District</div>
                    </div>

                    <div class="mb-3">
                        <label for="tehsil"><b>Tehsil:</b></label>
                        <select id="tehsil" name="tehsil_id" class="form-control" required disabled>
                            <option value="">Select Tehsil</option>
                        </select>
                        <div class="invalid-feedback">Please select a Tehsil</div>
                    </div>

                    <div class="mb-3">
                        <label for="village"><b>Village:</b></label>
                        <select id="village" name="village_id" class="form-control" required disabled>
                            <option value="">Select Village</option>
                        </select>
                        <div class="invalid-feedback">Please select a Village</div>
                    </div>

                            <div class="container mt-5">
                        <h3 class="text-center text-primary mb-4">Create Account</h3>
                        <div class="mb-3">
                            <label for="username" class="form-label required-field">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <small class="text-muted">This will be your login ID</small>
                            <div class="invalid-feedback">enter a valid username</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label required-field">Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label required-field">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        </div>
                             <!-- CAPTCHA Section -->
                        <div class="mb-3 captcha-container">
                            <label for="captcha" class="form-label">Enter CAPTCHA Code</label>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="captcha-image">
                                    <?php echo $_SESSION['captcha']; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary captcha-refresh-btn" onclick="refreshCaptcha()">Refresh
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <input type="text" class="form-control" id="captcha" name="captcha" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Register</button>
                        </div>
        <!-- Show success/error messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <div class="form-section">
        </form>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1">© 2025 All rights reserved, Contents Owned by Labour Department, A & N Administration</p>
            <p class="mb-1">
                Designed & Developed By : National Informatics Centre
            </p>
            <p class="mb-0">
                Supports:
                <i class="fab fa-firefox-browser"></i> Firefox 24.0+
                &nbsp;&nbsp;
                <i class="fab fa-chrome"></i> Google Chrome 35.0+
                &nbsp;&nbsp;
                <i class="fab fa-safari"></i> Safari 6.0+
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Font size adjustment
        document.getElementById('btn-increase').addEventListener('click', function() {
            document.body.classList.add('font-large');
            document.body.classList.remove('font-small');
        });
        
        document.getElementById('btn-orig').addEventListener('click', function() {
            document.body.classList.remove('font-large', 'font-small');
        });
        
        document.getElementById('btn-decrease').addEventListener('click', function() {
            document.body.classList.add('font-small');
            document.body.classList.remove('font-large');
        });
        
        // Theme switching
        document.getElementById('default-color').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.className = 'theme-default';
        });
        
        document.getElementById('high-contrast').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.className = 'theme-high-contrast';
        });
        
        document.getElementById('black-grey').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.className = 'theme-black-grey';
        });
        
        // Screen reader functionality
        document.getElementById('screen-reader').addEventListener('click', function(e) {
            e.preventDefault();
            const content = document.body.innerText;
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(content);
                window.speechSynthesis.speak(utterance);
            } else {
                alert('Text-to-speech is not supported in your browser.');
            }
        });

        // Display current date and time
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'short', 
                day: '2-digit', 
                month: '2-digit', 
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('current-date-time').textContent = 
                ' ' + now.toLocaleDateString('en-US', options).replace(/,/g, '');
        }
        
        updateDateTime();
        setInterval(updateDateTime, 60000);

        // Password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        
        function validatePassword() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords don't match");
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
        
        password.onchange = validatePassword;
        confirmPassword.onkeyup = validatePassword;

  // Helper function for API calls
async function fetchData(url) {
  try {
    const response = await fetch(url);
    if (!response.ok) throw new Error(`Server error: ${response.status}`);
    return await response.json();
  } catch (error) {
    console.error('Fetch failed:', error);
    alert(`Failed to load data. Please try again.\n\n(Error: ${error.message})`);
    return [];
  }
}

// State → District (unchanged)
document.getElementById('state').addEventListener('change', async function() {
    const stateId = this.value;
    const districtSelect = document.getElementById('district');
    
    districtSelect.innerHTML = '<option value="">Select District</option>';
    districtSelect.disabled = !stateId;

    if (stateId) {
        const data = await fetchData(`get_locations.php?type=districts&state_id=${stateId}`);
        data.forEach(d => {
            districtSelect.innerHTML += `<option value="${d.id}">${d.name}</option>`;
        });
    }

    // Reset child dropdowns
    document.getElementById('tehsil').innerHTML = '<option value="">Select Tehsil</option>';
    document.getElementById('tehsil').disabled = true;
    document.getElementById('village').innerHTML = '<option value="">Select Village</option>';
    document.getElementById('village').disabled = true;
});

// District → Tehsil (updated parameter name)
document.getElementById('district').addEventListener('change', async function() {
    const districtId = this.value;
    const tehsilSelect = document.getElementById('tehsil');
    
    tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
    tehsilSelect.disabled = !districtId;

    if (districtId) {
        const data = await fetchData(`get_locations.php?type=tehsils&district_id=${districtId}`);
        data.forEach(t => {
            tehsilSelect.innerHTML += `<option value="${t.id}">${t.name}</option>`;
        });
    }

    // Reset village dropdown
    document.getElementById('village').innerHTML = '<option value="">Select Village</option>';
    document.getElementById('village').disabled = true;
});

// Tehsil → Village (updated parameter name)
document.getElementById('tehsil').addEventListener('change', async function() {
    const tehsilId = this.value;
    const villageSelect = document.getElementById('village');
    
    villageSelect.innerHTML = '<option value="">Select Village</option>';
    villageSelect.disabled = !tehsilId;

    if (tehsilId) {
        const data = await fetchData(`get_locations.php?type=villages&tehsil_id=${tehsilId}`);
        data.forEach(v => {
            villageSelect.innerHTML += `<option value="${v.id}">${v.name}</option>`;
        });
    }
});

// Reusable fetch function
async function fetchData(url) {
    try {
        const response = await fetch(url);
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        alert('Failed to load data. Please try again.');
        return [];
    }
}
  // Refresh CAPTCHA
        function refreshCaptcha() {
            fetch('refresh_captcha.php')
                .then(response => response.text())
                .then(captcha => {
                    document.querySelector('.captcha-image').textContent = captcha;
                });
        }
        const form = document.getElementById('registrationForm');

// Validate fields on blur
const inputs = form.querySelectorAll('input, select, textarea');
inputs.forEach(input => {
    input.addEventListener('blur', () => {
        validateField(input);
    });
});

// Form submission validation
form.addEventListener('submit', function(e) {
    let isValid = true;
    
    // Validate all fields
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    // Validate password match
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    if (password.value !== confirmPassword.value) {
        confirmPassword.classList.add('is-invalid');
        confirmPassword.nextElementSibling.textContent = 'Passwords do not match';
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        // Scroll to first error
        const firstError = document.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    } else {
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
    }
});

function validateField(field) {
    // Skip validation for disabled fields
    if (field.disabled) return true;
    
    // Reset validation state
    field.classList.remove('is-invalid');
    
    // Check required fields
    if (field.required && !field.value.trim()) {
        field.classList.add('is-invalid');
        return false;
    }
    
    // Special validation for specific fields
    if (field.id === 'phone' && !/^\d{10}$/.test(field.value)) {
        field.classList.add('is-invalid');
        field.nextElementSibling.textContent = 'Phone number must be 10 digits';
        return false;
    }
    
    if (field.id === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
        field.classList.add('is-invalid');
        field.nextElementSibling.textContent = 'Please enter a valid email address';
        return false;
    }
    
    if (field.id === 'username' && !/^[a-zA-Z0-9_]{4,20}$/.test(field.value)) {
        field.classList.add('is-invalid');
        field.nextElementSibling.textContent = 'Username must be 4-20 characters (letters, numbers, underscore)';
        return false;
    }
    
    if (field.id === 'password' && field.value.length < 8) {
        field.classList.add('is-invalid');
        field.nextElementSibling.textContent = 'Password must be at least 8 characters';
        return false;
    }
    
    return true;
}
    </script>
</body>
</html>