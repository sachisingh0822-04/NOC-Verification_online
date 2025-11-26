<?php
// logout.php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();
session_unset();
// Redirect to index.php
header("Location: index.php");
exit();
?>
