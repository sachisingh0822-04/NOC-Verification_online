<?php
session_start();

// Database configuration
$db_host = '127.0.0.1';
$db_user = 'root'; // Change to your username
$db_pass = '1234'; // Change to your password
$db_name = 'mysql'; // Change to your DB name

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validate inputs
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Both username and password are required";
        header("Location: login.php");
        exit();
    }

    // Check if user exists
    $stmt = $conn->prepare("SELECT username, password FROM contractors WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid password";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Username not found. Please register first.";
        header("Location: register.php"); // Redirect to registration page
        exit();
    }
}

$conn->close();
?>