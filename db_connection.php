<?php
// db_connection.php
$host = '127.0.0.1';      // Database server hostname
$username = 'root';       // Database username
$password = '1234';           // Database password
$database = 'mysql'; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// You can test the connection by uncommenting the following line:
// echo "Connected successfully";
?>