<?php
session_start();
if (!isset($_SESSION['dept_login'])) {
    header("Location: ../index.php");
    exit();
}

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

// Get and validate input
$application_number = $_POST['application_number'] ?? null;
$status = $_POST['status'] ?? null;
$comments = $_POST['comments'] ?? '';

if (!$application_number || !$status) {
    die("Missing required parameters");
}

if (!in_array($status, ['approved', 'rejected'])) {
    die("Invalid status value");
}

// Database connection
$conn = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update application status
$query = "UPDATE workers 
          SET application_status = ?, 
              processed_at = NOW(),
              processed_by = ?,
              processing_comments = ?
          WHERE application_number = ?";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$processed_by = $_SESSION['dept_login']['username'];
$stmt->bind_param("ssss", $status, $processed_by, $comments, $application_number);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

// Redirect back to application details
header("Location: applications_details.php?application_number=" . urlencode($application_number));
exit();
?>