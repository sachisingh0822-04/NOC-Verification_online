<?php
session_start();

// Generate new CAPTCHA code
$_SESSION['captcha'] = substr(md5(rand()), 0, 6);

// Return the new CAPTCHA code
echo $_SESSION['captcha'];
?>