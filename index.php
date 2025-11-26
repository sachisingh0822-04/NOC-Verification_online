<?php
session_start();

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// On logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// CAPTCHA Generation
if (!isset($_SESSION['captcha'])) {
    $_SESSION['captcha'] = substr(md5(rand()), 0, 6); // 6-character random string
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    // Verify CAPTCHA first
    if (empty($_POST['captcha']) || $_POST['captcha'] !== $_SESSION['captcha']) {
        $login_error = "Invalid CAPTCHA code";
    } else {
        try {
            $username = $db->real_escape_string($_POST['username']);
            $password = $_POST['password']; // Don't escape the password for verification
            
            $query = "SELECT * FROM contractors WHERE username = '$username'";
            $result = $db->query($query);
            
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $login_error = "Invalid password. <a href='forgot_password.php'>Forgot password?</a>";
                }
            } else {
                $login_error = "Username not found. <a href='registeration_form.php'>Register here</a>";
            }
        } catch(Exception $e) {
            $login_error = "Login error. Please try again.";
        }
    }
    $_SESSION['captcha'] = substr(md5(rand()), 0, 6);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - NOC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
      body {background-color: #d6e1ef;font-family: Arial, sans-serif;transition: all 0.3s ease;}
      .navbar {  background-color:rgb(130, 185, 239);color: white;padding: 10px;transition: all 0.3s ease;}
      .nav-logo {  height: 150px;width: 170px;margin-right: 50px;}
      .nav-logo1 {  height: 150px;width: 250px;margin-right: 1px;}
      h1, h2 {  color: navy;margin: 0;font-size: 3rem;text-align: justified;}
      h2 {  font-size: 2rem;}
      .login-card { height: 450px;width: 500px;background-color: #ffffff;border-radius: 1rem;padding: 30px;box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); position: relative; padding-bottom: 20px;}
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
      .theme-high-contrast .login-card,
      .theme-high-contrast .captcha-container,
      .theme-high-contrast .form-control {background-color: #000000 !important;color: #ffff00 !important;border: 1px solid #ffff00;}
      .theme-high-contrast h1,
      .theme-high-contrast h2,
      .theme-high-contrast h3,
      .theme-high-contrast .form-label,
      .theme-high-contrast a {color: #ffff00 !important;}
      .theme-high-contrast input,
      .theme-high-contrast .login-card { border: 1px solid #ffff00 !important;}
      /* New Black and Grey Contrast Theme */
      .theme-black-grey {background-color: #000000;color: #e0e0e0;}
      .theme-black-grey .navbar,
      .theme-black-grey .header-bar,
      .theme-black-grey footer { background-color: #222222 !important;color: #ffffff !important;border-bottom: 2px solid #555555;}
      .theme-black-grey .btn-primary { background-color:rgb(51, 49, 49) !important;color: #ffffff !important;border: 1px solid #777777;}
      .theme-black-grey .login-card,
      .theme-black-grey .captcha-container,
      .theme-black-grey .form-control {background-color: #222222 !important;color: #e0e0e0 !important;border: 1px solid #555555;}
      .theme-black-grey h1,
      .theme-black-grey h2,
      .theme-black-grey h3,
      .theme-black-grey .form-label,
      .theme-black-grey a {color: #ffffff !important;}
      .theme-black-grey input,
      .theme-black-grey .login-card {border: 1px solid #555555 !important;}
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
      .img{ height: 450px;
        width: 650px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);}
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
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="loginDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            Login
        </button>
        <ul class="dropdown-menu" aria-labelledby="loginDropdown">
            <li><a class="dropdown-item" href="admin_login.php">As Admin</a></li>
            <li><a class="dropdown-item" href="index.php">As User</a></li>
            <li><a class="dropdown-item" href="dept_login.php">As Department</a></li>
        </ul>
    </div>
  </div>

  <!-- Main Content -->
  <!-- Main Content -->
<div class="container my-5">
    <div class="row align-items-center">
        <!-- Left: Image -->
        <div class="col-lg-5 mb-4 mb-lg-0">
            <img src="harGharTiranga_hindi.png" class="img">
        </div>

        <div class="col-lg-3 offset-lg-2">
    <div class="login-card" style="height: auto; min-height: 450px;"> <!-- Added height control -->
        <h3 class="text-center text-primary mb-4">LOGIN</h3>
        
        <?php if (isset($login_error)): ?>
            <div class="alert alert-danger"><?php echo $login_error; ?></div>
        <?php endif; ?>
        
        <form action="index.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required />
            </div>
            <!-- CAPTCHA Section -->
            <div class="mb-3 captcha-container">
                <label for="captcha" class="form-label">Enter CAPTCHA Code</label>
                <button type="button" class="btn btn-sm btn-outline-secondary captcha-refresh-btn" onclick="refreshCaptcha()">Refresh<i class="bi bi-arrow-clockwise"></i>
                    </button>
              <div class="row align-items-center g-2">  <!-- Added row with gutter -->
                <div class="col-auto">  <!-- Auto width column for CAPTCHA image -->
                  <div class="captcha-image d-flex align-items-center justify-content-center" 
                  style="height: 50px; min-width: 120px;">
                  <?php echo $_SESSION['captcha']; ?>
                  <br>
                  </div>
                 </div>
                 
        <div class="col">  <!-- Remaining width column for input -->
            <input type="text" class="form-control" id="captcha" name="captcha" required>
        </div>      
            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary btn-lg">Login</button>
            </div>
            
            <!-- Fixed Links Section -->
            <div class="login-links-container mt-3" style="position: absolute; bottom: 20px; left: 0; right: 0; padding: 0 30px;">
                <div class="d-flex justify-content-between">
                  
                    <div><br>
                        <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a>
                    </div>
                    <div><br>
                        <small>Don't have an account? <a href="registeration_form.php">Click here to register</a></small>
                    </div>
                </div>
            </div>
        </form>
      </div>
  </div>
    </div>
</div>
  
  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
      <p class="mb-1">© 2025 All rights reserved, Contents Owned by Labour Department,A & N Administration</p>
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

  <!-- Bootstrap JS -->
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
    document.getElementById('default-color').addEventListener('click', function() {
      document.body.className = 'theme-default';
    });
    
    document.getElementById('high-contrast').addEventListener('click', function() {
      document.body.className = 'theme-high-contrast';
    });
    
    document.getElementById('black-grey').addEventListener('click', function() {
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
    setInterval(updateDateTime, 60000); // Update every minute
    // Refresh CAPTCHA
        function refreshCaptcha() {
            fetch('refresh_captcha.php')
                .then(response => response.text())
                .then(captcha => {
                    document.querySelector('.captcha-image').textContent = captcha;
                });
        }
      
  </script>
</body>
</html>