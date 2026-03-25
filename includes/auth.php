<?php
session_start();

// Check if this is an AJAX request
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if ($is_ajax) {
        // Return JSON error for AJAX requests
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Authentication required. Please log in.']);
        exit;
    } else {
        // Redirect for regular requests
        $base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : '';
        header('Location: ' . $base . 'login.php');
        exit;
    }
}
