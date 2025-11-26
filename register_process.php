<?php
session_start();

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// Process form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required = ['name', 'gender', 'email', 'phone', 'address', 'state_id', 'username', 'password', 'confirm_password'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All required fields must be filled";
            header("Location: registration_form.php");
            exit();
        }
    }

    // Check if passwords match
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: registration_form.php");
        exit();
    }

    // Check if username already exists
    $username = $db->real_escape_string($_POST['username']);
    $checkUser = $db->query("SELECT id FROM contractors WHERE username = '$username'");
    if ($checkUser->num_rows > 0) {
        $_SESSION['error'] = "Username already exists";
        header("Location: registration_form.php");
        exit();
    }

    // Sanitize inputs
    $name = $db->real_escape_string($_POST['name']);
    $gender = $db->real_escape_string($_POST['gender']);
    $email = $db->real_escape_string($_POST['email']);
    $phone = $db->real_escape_string($_POST['phone']);
    $address = $db->real_escape_string($_POST['address']);
    $state_id = intval($_POST['state_id']);
    $district_id = intval($_POST['district_id'] ?? 0);
    $tehsil_id = intval($_POST['tehsil_id'] ?? 0);
    $village_id = intval($_POST['village_id'] ?? 0);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    // Insert into contractors table with username and password
    $stmt = $db->prepare("INSERT INTO contractors (name, gender, email, phone, address, state_id, district_id, tehsil_id, village_id, username, password) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssssiiiiss', $name, $gender, $email, $phone, $address, $state_id, $district_id, $tehsil_id, $village_id, $username, $password);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! You can now login.";
        header("Location: index.php?success=1");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $db->error;
        header("Location: registration_form.php?error=1");
        exit();
    }
} else {
    // Not a POST request, redirect to form
    header("Location: index.php");
    exit();
}
?>