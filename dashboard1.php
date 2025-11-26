<?php
session_start();
if (!isset($_SESSION['dept_login'])) {
    header("Location: login.php");  // Changed to login.php to prevent redirect loop
    exit();
}

// Database connection
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '1234';
$db_name = 'mysql';

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

$username = $_SESSION['dept_login']['username']; // Using username from session

// Get application counts - Fixed query to join with alc table
$pending_count = 0;
$forwarded_count = 0;
$total_count = 0;

$query = "SELECT w.application_status, COUNT(*) as count 
          FROM workers w
          JOIN alc a ON w.tehsil_id = a.tehsil_id 
          WHERE a.user_name = ? 
          GROUP BY w.application_status";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $total_count += $row['count'];
    if ($row['application_status'] == 'pending') {
        $pending_count = $row['count'];
    } elseif ($row['application_status'] == 'forwarded') {
        $forwarded_count = $row['count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALC Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {--primary-color: #2c3e50;--secondary-color: #34495e;--accent-color: #3498db;--light-color: #ecf0f1;--dark-color: #2c3e50;--success-color: #27ae60;--warning-color: #f39c12;--danger-color: #e74c3c;}
        body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background-color: #f5f7fa;color: #333;}
        .sidebar {position: fixed;top: 0;bottom: 0;left: 0;z-index: 100;padding: 20px 0 0;width: 250px;background: var(--primary-color);color: white;box-shadow: 2px 0 10px rgba(0,0,0,0.1);transition: all 0.3s;}
        .sidebar-header {padding: 10px 20px;margin-bottom: 20px;border-bottom: 1px solid rgba(255,255,255,0.1);}
        .sidebar .nav-link {color: rgba(255,255,255,0.8);padding: 12px 20px;margin: 5px 0;border-radius: 0;transition: all 0.3s;}
        .sidebar .nav-link:hover {background: rgba(255,255,255,0.1);color: white;}
        .sidebar .nav-link.active {background: var(--accent-color); color: white;font-weight: 600;}
        .sidebar .nav-link i {margin-right: 10px;width: 20px;text-align: center;}
        main {margin-left: 250px;padding: 30px;transition: all 0.3s;}
        .top-bar {background: white;padding: 15px 30px;margin: -30px -30px 30px;box-shadow: 0 2px 10px rgba(0,0,0,0.05);display: flex;justify-content: space-between;align-items: center;}    
        .card {border: none;border-radius: 8px;box-shadow: 0 2px 15px rgba(0,0,0,0.05);transition: transform 0.3s, box-shadow 0.3s;margin-bottom: 25px;}
        .card:hover {transform: translateY(-5px);box-shadow: 0 5px 20px rgba(0,0,0,0.1);}
        .card-header {background: white;border-bottom: 1px solid rgba(0,0,0,0.05);font-weight: 600;padding: 15px 20px;border-radius: 8px 8px 0 0 !important;}
        .stat-card {text-align: center;padding: 20px;}
        .stat-card .card-title { font-size: 16px; color:rgb(255, 255, 255); margin-bottom: 10px;}
        .stat-card .card-text {font-size: 36px; font-weight: 700;color:white;}
        .bg-primary {background-color: var(--accent-color) !important;}
        .bg-success {background-color: var(--success-color) !important;}
        .bg-info {background-color: var(--primary-color) !important;}
        .table {border-collapse: separate; border-spacing: 0;}
        .table thead th {background: #f8f9fa;border: none;font-weight: 600;color: #7f8c8d;}
        .table tbody tr {transition: all 0.2s;}
        .table tbody tr:hover {background: rgba(52, 152, 219, 0.05);}
        .badge {padding: 6px 10px;font-weight: 500;font-size: 12px;}
        .btn {border-radius: 4px;font-weight: 500;padding: 8px 16px;}
        .user-dropdown .dropdown-toggle::after {display: none;}
        .user-dropdown .btn {background: transparent;border: none;color: var(--dark-color);font-weight: 600;}
        .user-dropdown .dropdown-menu {border: none;box-shadow: 0 5px 15px rgba(0,0,0,0.1);border-radius: 8px;padding: 10px 0;}
        @media (max-width: 768px) {
            .sidebar {margin-left: -250px;}
            main {margin-left: 0;}
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>ALC Portal</h4>
        </div>
        
        <div class="position-sticky pt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="alc_dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="alc_applications.php">
                        <i class="fas fa-file-alt"></i> View Applications
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Top Bar -->
        <div class="top-bar">
            <h1 class="h4 mb-0">Labour Department</h1>
            <div class="user-dropdown">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($_SESSION['dept_login']['name']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card stat-card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-clock me-2"></i>Pending Applications</h5>
                        <p class="card-text"><?php echo $pending_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-check-circle me-2"></i>Forwarded Applications</h5>
                        <p class="card-text"><?php echo $forwarded_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-list-alt me-2"></i>Total Applications</h5>
                        <p class="card-text"><?php echo $total_count; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Applications Section -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Recent Applications</h5>
                <a href="alc_applications.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php
                // Fixed query to use work_name and join with alc table
                $query = "SELECT w.id, w.work_name as applicant_name, w.created_at as application_date, w.application_status 
                          FROM workers w
                          JOIN alc a ON w.tehsil_id = a.tehsil_id
                          WHERE a.user_name = ?
                          ORDER BY w.created_at DESC 
                          LIMIT 5";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-hover">';
                    echo '<thead class="thead-light"><tr><th>ID</th><th>Applicant Name</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>';
                    echo '<tbody>';
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td class="font-weight-bold">#' . htmlspecialchars($row['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['applicant_name']) . '</td>';
                        echo '<td>' . date('d M Y', strtotime($row['application_date'])) . '</td>';
                        echo '<td><span class="badge bg-' . ($row['application_status'] == 'pending' ? 'warning' : 'success') . '">' . ucfirst($row['application_status']) . '</span></td>';
                        echo '<td><a href="alc_applications_details.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye me-1"></i> View</a></td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-warning">';
                    echo '<h5><i class="fas fa-exclamation-triangle me-2"></i>No Applications Found</h5>';
                    echo '<p>No worker applications found for your ALC account.</p>';
                    
                    // Debug information
                    echo '<p>Debug info:</p>';
                    echo '<ul>';
                    echo '<li>ALC Username: ' . htmlspecialchars($username) . '</li>';
                    
                    // Check if tehsil_id exists in alc table
                    $debugQuery = "SELECT tehsil_id FROM alc WHERE user_name = ?";
                    $debugStmt = $conn->prepare($debugQuery);
                    $debugStmt->bind_param("s", $username);
                    $debugStmt->execute();
                    $tehsil = $debugStmt->get_result()->fetch_assoc();
                    
                    echo '<li>Tehsil ID: ' . ($tehsil ? $tehsil['tehsil_id'] : 'Not found') . '</li>';
                    
                    // Check workers count for this tehsil
                    if ($tehsil) {
                        $debugQuery = "SELECT COUNT(*) as worker_count FROM workers WHERE tehsil_id = ?";
                        $debugStmt = $conn->prepare($debugQuery);
                        $debugStmt->bind_param("i", $tehsil['tehsil_id']);
                        $debugStmt->execute();
                        $workerCount = $debugStmt->get_result()->fetch_assoc();
                        echo '<li>Total workers in tehsil: ' . $workerCount['worker_count'] . '</li>';
                    }
                    
                    echo '</ul>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add active class to current nav item
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = location.pathname.split('/').pop();
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>