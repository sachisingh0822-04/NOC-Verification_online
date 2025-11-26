<?php
// Start session and check authentication

session_start();

$inactive = 1800; // 30 minutes in seconds
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$_SESSION['timeout'] = time();

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Get counts from database
$contractor_count = 0;
$services_launched = 392511079; // Static for demo
$applications_received = 0; // Initialize variable
$received = 257437; // Static for demo
$delivered = 718612; // Static for demo
$processed = 31751; // Static for demo
$rejected = 31751; // Static for demo

// Get contractor count (Applications Received)
$result = $db->query("SELECT COUNT(*) as count FROM workers");
if ($result) {
    $row = $result->fetch_assoc();
    $contractor_count = $row['count'];
    $applications_received = $contractor_count; // Use this for Applications Received
}
$result->free();

// Format numbers with commas
function formatNumber($number) {
    return number_format($number);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - NOC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root { --primary-color: #2c3e50; --secondary-color: #34495e;--accent-color: #3498db; --light-color: #ecf0f1; --dark-color: #2c3e50; --success-color: #27ae60; --warning-color: #f39c12; --danger-color: #e74c3c;
    }
    
    body { margin: 0; background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6;}

    .sidebar { height: 100vh; width: 280px; position: fixed; top: 0; left: 0; background-color: var(--primary-color); padding-top: 20px; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); transition: all 0.3s ease;  z-index: 1000;}

    .sidebar-header {
      padding: 0 20px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 20px;
    }

    .sidebar-header h4 {
      color: white;
      font-weight: 600;
      margin-bottom: 5px;
    }

    .sidebar-header p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.85rem;
      margin: 0;
    }

    .sidebar .nav-link {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.95rem;
      padding: 12px 20px;
      margin: 5px 10px;
      border-radius: 5px;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
    }

    .sidebar .nav-link.active {
      background-color: var(--accent-color);
      color: white;
      font-weight: 500;
    }

    .sidebar .nav-link i {
      width: 24px;
      text-align: center;
      margin-right: 12px;
      font-size: 1rem;
    }

    .dropdown-menu {
      background-color: var(--secondary-color);
      border: none;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      margin-left: 10px;
      width: calc(100% - 20px);
    }

    .dropdown-item {
      color: rgba(255, 255, 255, 0.8);
      padding: 10px 15px;
      transition: all 0.2s ease;
      border-radius: 4px;
      margin: 2px 5px;
      display: flex;
      align-items: center;
    }

    .dropdown-item:hover, .dropdown-item:focus {
      background-color: rgba(255, 255, 255, 0.1);
      color: white;
      padding-left: 20px;
    }

    .dropdown-item i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    .dropdown-toggle::after {
      margin-left: auto;
      transition: transform 0.2s ease;
    }

    .dropdown-toggle[aria-expanded="true"]::after {
      transform: rotate(-180deg);
    }

    .main-content {
      margin-left: 280px;
      padding: 2.5rem;
      min-height: 100vh;
      transition: all 0.3s ease;
    }

    .dashboard-header {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #e0e6ed;
      position: relative;
    }

    .dashboard-header h2 {
      color: var(--dark-color);
      font-weight: 600;
      margin: 0;
      text-align: center;
    }

    .welcome-card {
      background: white;
      border-radius: 10px;
      padding: 2rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
    }

    .welcome-card h3 {
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .welcome-card p {
      color: #666;
      max-width: 700px;
    }
    .dashboard-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
}
.action-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .action-card h4 {
      color: var(--dark-color);
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .action-card p {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .action-card .icon {
      font-size: 1.5rem;
      color: var(--accent-color);
      margin-bottom: 15px;
    }
.dashboard-header {
  text-align: center;
  margin-bottom: 2rem;
}

.dashboard-header h1 {
  color: var(--primary-color);
  font-size: 2rem;
  margin-bottom: 0.5rem;
}

.dashboard-header p {
  color: #666;
  font-size: 1.1rem;
}

.quick-actions-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  margin-bottom: 2rem;
}

.quick-action-card {
  background: white;
  border-radius: 10px;
  padding: 1.5rem;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
  border-left: 4px solid var(--accent-color);
}

.quick-action-card h3 {
  color: var(--primary-color);
  margin-bottom: 0.5rem;
  font-size: 1.2rem;
}

.quick-action-card p {
  color: #666;
  margin-bottom: 1rem;
  font-size: 0.95rem;
}

.btn-primary {
  background-color: var(--accent-color);
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-primary:hover {
  background-color: #2980b9;
}
   .btn-action {
      background-color: var(--accent-color);
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 0.85rem;
      transition: all 0.2s ease;
    }

    .btn-action:hover {
      background-color: #2980b9;
      color: white;
    }
/* Keep your existing stat-card styles */
.stats-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 1.5rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      text-align: center;
    }
    
    .stat-card h3 {
      color: var(--primary-color);
      margin-bottom: 0.5rem;
      font-size: 1.1rem;
    }
    
    .stat-card .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--accent-color);
      margin: 0.5rem 0;
    }
    
    .stat-card .stat-label {
      color: #666;
      font-size: 0.9rem;
    }
    
    .activity-section {
      background: white;
      border-radius: 10px;
      padding: 1.5rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .sidebar {
        width: 250px;
        transform: translateX(-250px);
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .menu-toggle {
        display: block !important;
      }
    }

    .menu-toggle {
      display: none;
      background: var(--accent-color);
      color: white;
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      font-size: 1.2rem;
      cursor: pointer;
      transition: all 0.3s ease;
      position: absolute;
      left: 20px;
    }

    .menu-toggle:hover {
      background: #2980b9;
    }
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 2rem;
    }

    .action-card {
      background: white;
      border-radius: 10px;
      padding: 1.5rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      border-left: 4px solid var(--accent-color);
      cursor: pointer;
    }

    .action-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .action-card h4 {
      color: var(--dark-color);
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .action-card p {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .action-card .icon {
      font-size: 1.5rem;
      color: var(--accent-color);
      margin-bottom: 15px;
    }

    .btn-action {
      background-color: var(--accent-color);
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 0.85rem;
      transition: all 0.2s ease;
    }

    .btn-action:hover {
      background-color: #2980b9;
      color: white;
    }
    /* Animation for sidebar items */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .sidebar .nav-item {
      animation: fadeIn 0.3s ease forwards;
      opacity: 0;
    }
    /* Settings Dropdown Styles */
.settings-dropdown {
    position: relative;
    display: inline-block;
}

.settings-btn {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 5px 10px;
}

.settings-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
    border-radius: 5px;
}

.settings-content a {
    color: #333;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.settings-content a:hover {
    background-color: #f1f1f1;
}

.settings-dropdown:hover .settings-content {
    display: block;
}

    .sidebar .nav-item:nth-child(1) { animation-delay: 0.1s; }
    .sidebar .nav-item:nth-child(2) { animation-delay: 0.2s; }
    .sidebar .nav-item:nth-child(3) { animation-delay: 0.3s; }
    .sidebar .nav-item:nth-child(4) { animation-delay: 0.4s; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-header">
    <h4>NOC Dashboard</h4>
    <p>No Objection Certificate Portal</p>
  </div>
  <ul class="nav flex-column px-3">
    <li class="nav-item dropdown">
      <li class="nav-item">
        <a class="nav-link" href="index.php"><i class="fa fa-home me-2"></i>Home</a>
        </li>
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa-solid fa-file-circle-check me-2"></i> NOC Services
        </a>
      </li>
       <div class="settings-dropdown">
           <small><button class="settings-btn"><i class="fas fa-cog"></i></button></small>
            <div class="settings-content">
                <a href="forgot_password.php"><i class="fas fa-key"></i> Forgot Password</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
   <div class="dashboard-header">
    <h1>NOC Dashboard</h1>
  </div>

  <!-- Quick Actions Section (Apply for NOC) -->
  <div class="quick-action-card" onclick="window.location.href='noc_reg.php'">
    <h3>Apply for NOC</h3>
    <p>Submit a new application for No Objection Certificate</p>
    <button class="btn-primary" onclick="window.location.href='noc_reg.php'">Start Application</button>
  </div>
  <br>
  <div class="action-card" onclick="window.location.href='#'">
      <div class="icon">
        <i class="fas fa-search"></i>
      </div>
      <h4>Track Application</h4>
      <p>Check the status of your submitted applications</p>
      <button class="btn-action">Track Now</button>
    </div>
<br>
  <!-- Stats Container -->
  <div class="stats-container">
    <!-- National Count Card -->
    <div class="stat-card">
      <h3>NATIONAL COUNT</h3>
      <div class="stat-value">3,699</div>
      <div class="stat-label">SERVICES LAUNCHED</div>
    </div>
    
    <!-- Applications Received Card -->
    <div class="stat-card">
    <h3>APPLICATIONS RECEIVED</h3>
    <div class="stat-value"><?php echo formatNumber($applications_received); ?></div>
    </div>
    
    <!-- Received Card -->
    <div class="stat-card">
      <h3>RECEIVED</h3>
      <div class="stat-value">308,927</div>
    </div>
    
    <!-- Delivered Card -->
    <div class="stat-card">
      <h3>DELIVERED</h3>
      <div class="stat-value">257,437</div>
    </div>
    
    <!-- Processed Card -->
    <div class="stat-card">
      <h3>PROCESSED</h3>
      <div class="stat-value">718,612</div>
    </div>
    
    <!-- Rejected Card -->
    <div class="stat-card">
      <h3>REJECTED</h3>
      <div class="stat-value">31,751</div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  
  // Initialize Bootstrap dropdowns
  var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
  var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
    return new bootstrap.Dropdown(dropdownToggleEl)
  });
  
  // Highlight current page in sidebar
  document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link, .dropdown-item');
    
    navLinks.forEach(link => {
      if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
        // Also highlight parent dropdown if this is a dropdown item
        if (link.classList.contains('dropdown-item')) {
          link.closest('.dropdown').querySelector('.dropdown-toggle').classList.add('active');
        }
      }
    });
  });
</script>
</body>
</html>