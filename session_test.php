<?php
session_start();

// Part 1: Set a session variable
if (!isset($_SESSION['test_value'])) {
    $_SESSION['test_value'] = 'Hello from session!';
    echo "<h1>Session variable 'test_value' set. Refresh this page.</h1>";
    echo "<p>Session ID: " . session_id() . "</p>";
} else {
    // Part 2: Read the session variable
    echo "<h1>Session variable 'test_value' retrieved: " . $_SESSION['test_value'] . "</h1>";
    echo "<p>Session ID: " . session_id() . "</p>";
    echo "<p>If you see this, sessions are likely working!</p>";
    // Optional: Unset it for subsequent tests
    // unset($_SESSION['test_value']);
}

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

?>