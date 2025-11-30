<?php
require_once 'config/database.php';

// Destroy session
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Clear any other cookies
setcookie('PHPSESSID', '', time() - 3600, '/');

// Redirect to login page with success message
$_SESSION['success'] = 'You have been logged out successfully.';
header('Location: login.php');
exit();
?>