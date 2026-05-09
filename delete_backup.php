<?php
session_start();
require_once 'connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_GET['file'])) {
    $filename = basename($_GET['file']);
    $filepath = 'backups/' . $filename;
    
    if (file_exists($filepath) && is_file($filepath)) {
        unlink($filepath);
        $_SESSION['success_message'] = "Backup deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Backup file not found.";
    }
}

header("Location: settings.php");
exit();
?>