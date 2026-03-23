<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : '';
    header('Location: ' . $base . 'login.php');
    exit;
}
