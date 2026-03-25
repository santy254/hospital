<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// Destroy the session
session_destroy();

// Start a new session to prevent session fixation
session_start();
session_regenerate_id(true);

// Clear any remaining session data
$_SESSION = array();
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
