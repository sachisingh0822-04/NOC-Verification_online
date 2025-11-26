<?php
session_start();
if (!isset($_SESSION['dept_login'])) {
    header("Location: ../index.php");
    exit();
}

// Database connection
$conn = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_SESSION['dept_login']['username'];
$tehsil_id = $_SESSION['dept_login']['tehsil_id'];

// Fetch applications for the current ALC user
$query = "SELECT 
            w.id,
            w.application_number,
            w.work_name,
            w.created_at,
            w.application_status,
            a.name as alc_name
          FROM workers w
          JOIN alc a ON w.tehsil_id = a.tehsil_id
          WHERE a.user_name = ?
          ORDER BY w.created_at DESC";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $username);
if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - ALC Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            width: 250px;
            background-color: #212529;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, .75);
        }
        .sidebar .nav-link.active {
            color: #fff;
            font-weight: bold;
        }
        main {
            margin-left: 250px;
            padding: 20px;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-approved {
            background-color: #28a745;
            color: white;
        }
        .badge-rejected {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="position-sticky pt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard1.php">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="alc_applications.php">
                        <i class="fas fa-file-alt me-2"></i> View Applications
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="fas fa-file-alt me-2"></i>Applications</h1>
        </div>
        
        <div class="card">
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Application No.</th>
                                    <th>Work Name</th>
                                    <th>ALC Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <?php
                                    $status_class = match($row['application_status']) {
                                        'pending' => 'badge-pending',
                                        'approved' => 'badge-approved',
                                        'rejected' => 'badge-rejected',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['application_number']) ?></td>
                                        <td><?= htmlspecialchars($row['work_name']) ?></td>
                                        <td><?= htmlspecialchars($row['alc_name']) ?></td>
                                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                        <td><span class="badge <?= $status_class ?>"><?= ucfirst($row['application_status']) ?></span></td>
                                        <td>
                                            <a href="applications_details.php?application_number=<?= urlencode($row['application_number']) ?>" 
                                               class="btn btn-sm btn-primary me-1">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>No applications found</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Highlight active sidebar link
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
<?php
$stmt->close();
$conn->close();
?>