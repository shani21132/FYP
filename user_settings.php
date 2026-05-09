<?php
session_start();
require_once 'connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// Initialize variables
$success_message = '';
$error_message = '';

// Get current settings
function getSetting($conn, $key) {
    $stmt = $conn->prepare("SELECT value FROM settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['value'];
    }
    return '';
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_general_settings'])) {
        $settings = [
            'site_name' => trim($_POST['site_name']),
            'site_email' => trim($_POST['site_email']),
            'site_phone' => trim($_POST['site_phone']),
            'site_address' => trim($_POST['site_address']),
            'site_description' => trim($_POST['site_description']),
            'site_keywords' => trim($_POST['site_keywords']),
            'site_language' => $_POST['site_language'],
            'timezone' => $_POST['timezone'],
            'date_format' => $_POST['date_format'],
            'time_format' => $_POST['time_format'],
            'currency' => $_POST['currency'],
            'currency_symbol' => $_POST['currency_symbol']
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "General settings updated successfully!";
    }
    
    if (isset($_POST['update_security_settings'])) {
        $settings = [
            'require_email_verification' => isset($_POST['require_email_verification']) ? '1' : '0',
            'allow_registration' => isset($_POST['allow_registration']) ? '1' : '0',
            'max_login_attempts' => $_POST['max_login_attempts'],
            'session_timeout' => $_POST['session_timeout'],
            'password_min_length' => $_POST['password_min_length'],
            'require_special_char' => isset($_POST['require_special_char']) ? '1' : '0',
            'require_numbers' => isset($_POST['require_numbers']) ? '1' : '0',
            'require_uppercase' => isset($_POST['require_uppercase']) ? '1' : '0',
            'enable_captcha' => isset($_POST['enable_captcha']) ? '1' : '0',
            'enable_2fa' => isset($_POST['enable_2fa']) ? '1' : '0'
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "Security settings updated successfully!";
    }
    
    if (isset($_POST['update_email_settings'])) {
        $settings = [
            'smtp_host' => trim($_POST['smtp_host']),
            'smtp_port' => trim($_POST['smtp_port']),
            'smtp_username' => trim($_POST['smtp_username']),
            'smtp_password' => trim($_POST['smtp_password']),
            'smtp_encryption' => $_POST['smtp_encryption'],
            'mail_from_address' => trim($_POST['mail_from_address']),
            'mail_from_name' => trim($_POST['mail_from_name']),
            'welcome_email_subject' => trim($_POST['welcome_email_subject']),
            'welcome_email_body' => trim($_POST['welcome_email_body']),
            'notification_email' => trim($_POST['notification_email'])
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "Email settings updated successfully!";
    }
    
    if (isset($_POST['update_social_settings'])) {
        $settings = [
            'facebook_url' => trim($_POST['facebook_url']),
            'twitter_url' => trim($_POST['twitter_url']),
            'instagram_url' => trim($_POST['instagram_url']),
            'linkedin_url' => trim($_POST['linkedin_url']),
            'youtube_url' => trim($_POST['youtube_url']),
            'google_maps_api' => trim($_POST['google_maps_api']),
            'google_analytics_id' => trim($_POST['google_analytics_id']),
            'recaptcha_site_key' => trim($_POST['recaptcha_site_key']),
            'recaptcha_secret_key' => trim($_POST['recaptcha_secret_key']),
            'social_share_enabled' => isset($_POST['social_share_enabled']) ? '1' : '0'
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "Social media settings updated successfully!";
    }
    
    if (isset($_POST['update_maintenance_settings'])) {
        $settings = [
            'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0',
            'maintenance_message' => trim($_POST['maintenance_message']),
            'enable_backup' => isset($_POST['enable_backup']) ? '1' : '0',
            'backup_frequency' => $_POST['backup_frequency'],
            'keep_backups' => $_POST['keep_backups'],
            'enable_logging' => isset($_POST['enable_logging']) ? '1' : '0',
            'log_retention_days' => $_POST['log_retention_days'],
            'enable_error_reporting' => isset($_POST['enable_error_reporting']) ? '1' : '0',
            'cache_enabled' => isset($_POST['cache_enabled']) ? '1' : '0',
            'cache_duration' => $_POST['cache_duration']
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "Maintenance settings updated successfully!";
    }
    
    if (isset($_POST['update_notification_settings'])) {
        $settings = [
            'notify_new_user' => isset($_POST['notify_new_user']) ? '1' : '0',
            'notify_new_trip' => isset($_POST['notify_new_trip']) ? '1' : '0',
            'notify_new_booking' => isset($_POST['notify_new_booking']) ? '1' : '0',
            'notify_payment_received' => isset($_POST['notify_payment_received']) ? '1' : '0',
            'notify_system_errors' => isset($_POST['notify_system_errors']) ? '1' : '0',
            'email_notifications' => isset($_POST['email_notifications']) ? '1' : '0',
            'sms_notifications' => isset($_POST['sms_notifications']) ? '1' : '0',
            'push_notifications' => isset($_POST['push_notifications']) ? '1' : '0',
            'notification_sound' => isset($_POST['notification_sound']) ? '1' : '0',
            'notification_email_template' => $_POST['notification_email_template']
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            $stmt->execute();
            $stmt->close();
        }
        
        $success_message = "Notification settings updated successfully!";
    }
    
    if (isset($_POST['test_email'])) {
        $to = getSetting($conn, 'notification_email') ?: $_SESSION['email'];
        $subject = "Test Email from QJ Travels";
        $message = "This is a test email to verify your email settings are working correctly.\n\n";
        $message .= "If you receive this email, your SMTP settings are configured properly.\n";
        $message .= "Time: " . date('Y-m-d H:i:s') . "\n";
        $message .= "System: QJ Travels\n";
        
        $headers = "From: " . getSetting($conn, 'mail_from_address') . "\r\n";
        $headers .= "Reply-To: " . getSetting($conn, 'mail_from_address') . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        if (mail($to, $subject, $message, $headers)) {
            $success_message = "Test email sent successfully to $to";
        } else {
            $error_message = "Failed to send test email. Check your SMTP settings.";
        }
    }
    
    if (isset($_POST['clear_cache'])) {
        // Clear cache directory
        $cache_dir = "cache/";
        if (file_exists($cache_dir)) {
            $files = glob($cache_dir . '*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            $success_message = "Cache cleared successfully!";
        } else {
            $error_message = "Cache directory not found.";
        }
    }
    
    if (isset($_POST['create_backup'])) {
        $backup_file = 'backups/backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        if (!file_exists('backups/')) {
            mkdir('backups/', 0777, true);
        }
        
        // Get all tables
        $tables = array();
        $result = $conn->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }
        
        $output = "-- QJ Travels Database Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- PHP Version: " . phpversion() . "\n\n";
        
        foreach ($tables as $table) {
            $output .= "--\n-- Table structure for table `$table`\n--\n\n";
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            
            $create_table = $conn->query("SHOW CREATE TABLE `$table`");
            $row2 = $create_table->fetch_row();
            $output .= $row2[1] . ";\n\n";
            
            $output .= "--\n-- Dumping data for table `$table`\n--\n\n";
            
            $result = $conn->query("SELECT * FROM `$table`");
            $num_fields = $result->field_count;
            
            while ($row = $result->fetch_row()) {
                $output .= "INSERT INTO `$table` VALUES(";
                for ($j = 0; $j < $num_fields; $j++) {
                    $row[$j] = addslashes($row[$j]);
                    $row[$j] = str_replace("\n", "\\n", $row[$j]);
                    if (isset($row[$j])) {
                        $output .= '"' . $row[$j] . '"';
                    } else {
                        $output .= '""';
                    }
                    if ($j < ($num_fields - 1)) {
                        $output .= ',';
                    }
                }
                $output .= ");\n";
            }
            $output .= "\n";
        }
        
        if (file_put_contents($backup_file, $output)) {
            $success_message = "Database backup created successfully: " . basename($backup_file);
        } else {
            $error_message = "Failed to create database backup.";
        }
    }
    
    if (isset($_POST['reset_settings'])) {
        $confirmation = trim($_POST['reset_confirmation']);
        if ($confirmation === 'RESET') {
            $conn->query("DELETE FROM settings");
            $success_message = "All settings have been reset to default values!";
        } else {
            $error_message = "Confirmation word 'RESET' was not entered correctly.";
        }
    }
}

// Get all settings
$settings = [];
$result = $conn->query("SELECT setting_key, value FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - QJ Travels Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --ocean-blue: #1E90FF;
            --sunset-coral: #FF6B6B;
            --light-blue: #90e0ef;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --dark-gray: #333333;
            --accent-color: #48cae4;
            --navy-blue: #0a192f;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--white);
            min-height: 100vh;
            background: linear-gradient(-45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue), var(--sunset-coral));
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            margin: 0;
            padding: 0;
            position: relative;
        }

        /* Floating background shapes */
        body:before, body:after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            filter: blur(50px);
            z-index: -1;
            animation: float 15s infinite ease-in-out;
        }

        body:before {
            top: 20%;
            left: 10%;
            background: rgba(30, 144, 255, 0.2);
        }

        body:after {
            bottom: 20%;
            right: 10%;
            background: rgba(255, 107, 107, 0.2);
            animation-delay: 5s;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        /* Dashboard content sections */
        .dashboard-section {
            background-color: rgba(10, 25, 47, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            margin: 20px 0;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .dashboard-section:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Navbar */
        .navbar {
            padding: 15px 0;
            transition: all 0.5s ease;
            background: rgba(10, 25, 47, 0.98);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--white);
        }

        .nav-link {
            font-weight: 500;
            margin: 0 12px;
            position: relative;
            color: var(--white) !important;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            background: var(--sunset-coral);
            bottom: -2px;
            left: 0;
            transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }

        /* Sidebar */
        .sidebar {
            background: rgba(10, 25, 47, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            min-height: 100vh;
            position: sticky;
            top: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
        }

        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* User info */
        .user-welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: white;
            font-weight: bold;
        }

        /* Form controls */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--accent-color);
            color: var(--white);
            box-shadow: 0 0 0 0.25rem rgba(72, 202, 228, 0.25);
        }

        .form-label {
            color: var(--white);
            font-weight: 500;
            margin-bottom: 8px;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 4px 20px rgba(30, 144, 255, 0.4);
        }

        .btn-primary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
        }

        .btn-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            background: rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }

        .btn-warning {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .btn-warning:hover {
            background: rgba(255, 193, 7, 0.3);
            color: #ffc107;
        }

        .btn-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .btn-success:hover {
            background: rgba(40, 167, 69, 0.3);
            color: #28a745;
        }

        .btn-info {
            background: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
            border: 1px solid rgba(23, 162, 184, 0.3);
        }

        .btn-info:hover {
            background: rgba(23, 162, 184, 0.3);
            color: #17a2b8;
        }

        /* Badges */
        .badge {
            padding: 6px 10px;
            font-weight: 500;
            border-radius: 50px;
        }

        .badge-primary {
            background-color: rgba(30, 144, 255, 0.2);
            color: var(--ocean-blue);
            border: 1px solid var(--ocean-blue);
        }

        .badge-success {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .badge-warning {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid #ffc107;
        }

        .badge-danger {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        /* Alert messages */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Settings card */
        .settings-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .settings-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .settings-card h5 {
            color: var(--white);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Toggle switch */
        .form-check-input:checked {
            background-color: var(--ocean-blue);
            border-color: var(--ocean-blue);
        }

        .form-check-input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(72, 202, 228, 0.25);
        }

        /* Form switch */
        .form-switch .form-check-input {
            width: 3em;
            height: 1.5em;
        }

        /* Info tooltip */
        .info-tooltip {
            color: var(--light-blue);
            cursor: help;
            margin-left: 5px;
        }

        /* Tab navigation */
        .nav-tabs {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-tabs .nav-link {
            color: rgba(255, 255, 255, 0.7);
            background: transparent;
            border: none;
            margin-bottom: -1px;
            padding: 10px 20px;
        }

        .nav-tabs .nav-link.active {
            color: var(--white);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-bottom-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.05);
        }

        /* System info card */
        .system-info-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .system-info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .system-info-item:last-child {
            border-bottom: none;
        }

        .system-info-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .system-info-value {
            color: var(--white);
            font-weight: 500;
        }

        /* Code preview */
        .code-preview {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 5px;
            padding: 15px;
            font-family: monospace;
            font-size: 0.9rem;
            color: var(--light-blue);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow-x: auto;
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .sidebar {
                height: auto;
                margin-bottom: 20px;
                position: relative;
                top: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">QJ TRAVELS ADMIN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="settings.php">Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_dashboard.php">User View</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">View Website</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="user-welcome">
                        <div class="user-avatar">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h5 class="text-white">Admin Panel</h5>
                        <p class="text-muted">System Settings</p>
                    </div>
                    
                    <h5 class="text-white mb-4">Settings Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="#general" class="active"><i class="fas fa-cog"></i> General</a></li>
                        <li><a href="#security"><i class="fas fa-shield-alt"></i> Security</a></li>
                        <li><a href="#email"><i class="fas fa-envelope"></i> Email</a></li>
                        <li><a href="#social"><i class="fas fa-share-alt"></i> Social Media</a></li>
                        <li><a href="#maintenance"><i class="fas fa-tools"></i> Maintenance</a></li>
                        <li><a href="#notifications"><i class="fas fa-bell"></i> Notifications</a></li>
                        <li><a href="#system"><i class="fas fa-server"></i> System Info</a></li>
                        <li><a href="#backup"><i class="fas fa-database"></i> Backup & Restore</a></li>
                    </ul>
                    
                    <!-- Quick Actions -->
                    <div class="mt-4 p-3 bg-dark rounded">
                        <h6 class="text-white mb-3">Quick Actions</h6>
                        <button class="btn btn-info btn-sm w-100 mb-2" onclick="clearCache()">
                            <i class="fas fa-broom me-2"></i>Clear Cache
                        </button>
                        <button class="btn btn-warning btn-sm w-100 mb-2" onclick="testEmail()">
                            <i class="fas fa-envelope me-2"></i>Test Email
                        </button>
                        <button class="btn btn-success btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#backupModal">
                            <i class="fas fa-database me-2"></i>Create Backup
                        </button>
                        <button class="btn btn-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#resetModal">
                            <i class="fas fa-redo me-2"></i>Reset Settings
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Messages -->
                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- General Settings -->
                <div class="dashboard-section" id="general">
                    <h2 class="text-white mb-4">General Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Site Information</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Site Name</label>
                                        <input type="text" class="form-control" name="site_name" 
                                               value="<?php echo htmlspecialchars($settings['site_name'] ?? 'QJ Travels'); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Site Email</label>
                                        <input type="email" class="form-control" name="site_email" 
                                               value="<?php echo htmlspecialchars($settings['site_email'] ?? 'info@qjtravels.com'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" name="site_phone" 
                                               value="<?php echo htmlspecialchars($settings['site_phone'] ?? '+1 (555) 123-4567'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="site_address" rows="2"><?php echo htmlspecialchars($settings['site_address'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>SEO & Metadata</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Site Description</label>
                                        <textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? 'Your premium travel experience'); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Keywords (comma separated)</label>
                                        <textarea class="form-control" name="site_keywords" rows="2"><?php echo htmlspecialchars($settings['site_keywords'] ?? 'travel, tourism, vacation, booking, hotels'); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="settings-card">
                                    <h5>Language & Time</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Default Language</label>
                                        <select class="form-select" name="site_language">
                                            <option value="en" <?php echo ($settings['site_language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                                            <option value="es" <?php echo ($settings['site_language'] ?? '') === 'es' ? 'selected' : ''; ?>>Spanish</option>
                                            <option value="fr" <?php echo ($settings['site_language'] ?? '') === 'fr' ? 'selected' : ''; ?>>French</option>
                                            <option value="de" <?php echo ($settings['site_language'] ?? '') === 'de' ? 'selected' : ''; ?>>German</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Timezone</label>
                                        <select class="form-select" name="timezone">
                                            <?php
                                            $timezones = timezone_identifiers_list();
                                            $current_tz = $settings['timezone'] ?? 'UTC';
                                            foreach ($timezones as $tz) {
                                                echo '<option value="' . $tz . '" ' . ($tz === $current_tz ? 'selected' : '') . '>' . $tz . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="settings-card">
                                    <h5>Date & Time Format</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Date Format</label>
                                        <select class="form-select" name="date_format">
                                            <option value="Y-m-d" <?php echo ($settings['date_format'] ?? 'Y-m-d') === 'Y-m-d' ? 'selected' : ''; ?>>YYYY-MM-DD</option>
                                            <option value="m/d/Y" <?php echo ($settings['date_format'] ?? '') === 'm/d/Y' ? 'selected' : ''; ?>>MM/DD/YYYY</option>
                                            <option value="d/m/Y" <?php echo ($settings['date_format'] ?? '') === 'd/m/Y' ? 'selected' : ''; ?>>DD/MM/YYYY</option>
                                            <option value="F j, Y" <?php echo ($settings['date_format'] ?? '') === 'F j, Y' ? 'selected' : ''; ?>>Month Day, Year</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Time Format</label>
                                        <select class="form-select" name="time_format">
                                            <option value="H:i:s" <?php echo ($settings['time_format'] ?? 'H:i:s') === 'H:i:s' ? 'selected' : ''; ?>>24-hour (14:30:00)</option>
                                            <option value="h:i:s A" <?php echo ($settings['time_format'] ?? '') === 'h:i:s A' ? 'selected' : ''; ?>>12-hour (02:30:00 PM)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="settings-card">
                                    <h5>Currency Settings</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Currency Code</label>
                                        <select class="form-select" name="currency">
                                            <option value="USD" <?php echo ($settings['currency'] ?? 'USD') === 'USD' ? 'selected' : ''; ?>>US Dollar (USD)</option>
                                            <option value="EUR" <?php echo ($settings['currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>Euro (EUR)</option>
                                            <option value="GBP" <?php echo ($settings['currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>British Pound (GBP)</option>
                                            <option value="INR" <?php echo ($settings['currency'] ?? '') === 'INR' ? 'selected' : ''; ?>>Indian Rupee (INR)</option>
                                            <option value="JPY" <?php echo ($settings['currency'] ?? '') === 'JPY' ? 'selected' : ''; ?>>Japanese Yen (JPY)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Currency Symbol</label>
                                        <input type="text" class="form-control" name="currency_symbol" 
                                               value="<?php echo htmlspecialchars($settings['currency_symbol'] ?? '$'); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_general_settings" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save General Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="dashboard-section" id="security">
                    <h2 class="text-white mb-4">Security Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Authentication</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="require_email_verification" 
                                                   id="require_email_verification" <?php echo isset($settings['require_email_verification']) && $settings['require_email_verification'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="require_email_verification">
                                                Require Email Verification
                                                <i class="fas fa-info-circle info-tooltip" title="Users must verify their email before logging in"></i>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="allow_registration" 
                                                   id="allow_registration" <?php echo isset($settings['allow_registration']) && $settings['allow_registration'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="allow_registration">
                                                Allow New Registrations
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="enable_captcha" 
                                                   id="enable_captcha" <?php echo isset($settings['enable_captcha']) && $settings['enable_captcha'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="enable_captcha">
                                                Enable CAPTCHA on Login
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="enable_2fa" 
                                                   id="enable_2fa" <?php echo isset($settings['enable_2fa']) && $settings['enable_2fa'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="enable_2fa">
                                                Enable Two-Factor Authentication
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Password Policy</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Minimum Password Length</label>
                                        <input type="number" class="form-control" name="password_min_length" 
                                               value="<?php echo htmlspecialchars($settings['password_min_length'] ?? '8'); ?>" min="6" max="32">
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="require_uppercase" 
                                                   id="require_uppercase" <?php echo isset($settings['require_uppercase']) && $settings['require_uppercase'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="require_uppercase">
                                                Require Uppercase Letters
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="require_numbers" 
                                                   id="require_numbers" <?php echo isset($settings['require_numbers']) && $settings['require_numbers'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="require_numbers">
                                                Require Numbers
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="require_special_char" 
                                                   id="require_special_char" <?php echo isset($settings['require_special_char']) && $settings['require_special_char'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="require_special_char">
                                                Require Special Characters
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Session & Login</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Maximum Login Attempts</label>
                                        <input type="number" class="form-control" name="max_login_attempts" 
                                               value="<?php echo htmlspecialchars($settings['max_login_attempts'] ?? '5'); ?>" min="3" max="10">
                                        <small class="text-muted">After this many failed attempts, account will be locked for 30 minutes</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Session Timeout (minutes)</label>
                                        <input type="number" class="form-control" name="session_timeout" 
                                               value="<?php echo htmlspecialchars($settings['session_timeout'] ?? '30'); ?>" min="5" max="240">
                                        <small class="text-muted">User will be logged out after inactivity</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_security_settings" class="btn btn-primary">
                                    <i class="fas fa-shield-alt me-2"></i>Save Security Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Email Settings -->
                <div class="dashboard-section" id="email">
                    <h2 class="text-white mb-4">Email Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>SMTP Configuration</h5>
                                    <div class="mb-3">
                                        <label class="form-label">SMTP Host</label>
                                        <input type="text" class="form-control" name="smtp_host" 
                                               value="<?php echo htmlspecialchars($settings['smtp_host'] ?? 'smtp.gmail.com'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">SMTP Port</label>
                                        <input type="number" class="form-control" name="smtp_port" 
                                               value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Encryption</label>
                                        <select class="form-select" name="smtp_encryption">
                                            <option value="tls" <?php echo ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                            <option value="ssl" <?php echo ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                            <option value="" <?php echo empty($settings['smtp_encryption']) ? 'selected' : ''; ?>>None</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>SMTP Credentials</h5>
                                    <div class="mb-3">
                                        <label class="form-label">SMTP Username</label>
                                        <input type="text" class="form-control" name="smtp_username" 
                                               value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">SMTP Password</label>
                                        <input type="password" class="form-control" name="smtp_password" 
                                               value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>">
                                        <small class="text-muted">Leave empty to keep current password</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Email Settings</h5>
                                    <div class="mb-3">
                                        <label class="form-label">From Email Address</label>
                                        <input type="email" class="form-control" name="mail_from_address" 
                                               value="<?php echo htmlspecialchars($settings['mail_from_address'] ?? 'noreply@qjtravels.com'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">From Name</label>
                                        <input type="text" class="form-control" name="mail_from_name" 
                                               value="<?php echo htmlspecialchars($settings['mail_from_name'] ?? 'QJ Travels'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Notification Email</label>
                                        <input type="email" class="form-control" name="notification_email" 
                                               value="<?php echo htmlspecialchars($settings['notification_email'] ?? 'admin@qjtravels.com'); ?>">
                                        <small class="text-muted">Where system notifications will be sent</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Welcome Email Template</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <input type="text" class="form-control" name="welcome_email_subject" 
                                               value="<?php echo htmlspecialchars($settings['welcome_email_subject'] ?? 'Welcome to QJ Travels!'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Body Template</label>
                                        <textarea class="form-control" name="welcome_email_body" rows="5"><?php echo htmlspecialchars($settings['welcome_email_body'] ?? 'Dear {username},

Welcome to QJ Travels! We are excited to have you on board.

Your account has been successfully created. You can now start planning your trips with us.

Best regards,
QJ Travels Team'); ?></textarea>
                                        <small class="text-muted">Use {username} for dynamic content</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" name="update_email_settings" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Email Settings
                                    </button>
                                    <button type="submit" name="test_email" class="btn btn-info">
                                        <i class="fas fa-paper-plane me-2"></i>Send Test Email
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Social Media Settings -->
                <div class="dashboard-section" id="social">
                    <h2 class="text-white mb-4">Social Media & API Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Social Media Links</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Facebook URL</label>
                                        <input type="url" class="form-control" name="facebook_url" 
                                               value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Twitter URL</label>
                                        <input type="url" class="form-control" name="twitter_url" 
                                               value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Instagram URL</label>
                                        <input type="url" class="form-control" name="instagram_url" 
                                               value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" class="form-control" name="linkedin_url" 
                                               value="<?php echo htmlspecialchars($settings['linkedin_url'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">YouTube URL</label>
                                        <input type="url" class="form-control" name="youtube_url" 
                                               value="<?php echo htmlspecialchars($settings['youtube_url'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="social_share_enabled" 
                                                   id="social_share_enabled" <?php echo isset($settings['social_share_enabled']) && $settings['social_share_enabled'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="social_share_enabled">
                                                Enable Social Sharing
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>API Integrations</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Google Maps API Key</label>
                                        <input type="text" class="form-control" name="google_maps_api" 
                                               value="<?php echo htmlspecialchars($settings['google_maps_api'] ?? ''); ?>">
                                        <small class="text-muted">Required for location maps</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Google Analytics ID</label>
                                        <input type="text" class="form-control" name="google_analytics_id" 
                                               value="<?php echo htmlspecialchars($settings['google_analytics_id'] ?? ''); ?>">
                                        <small class="text-muted">Example: UA-XXXXXXXXX-X</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">reCAPTCHA Site Key</label>
                                        <input type="text" class="form-control" name="recaptcha_site_key" 
                                               value="<?php echo htmlspecialchars($settings['recaptcha_site_key'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">reCAPTCHA Secret Key</label>
                                        <input type="text" class="form-control" name="recaptcha_secret_key" 
                                               value="<?php echo htmlspecialchars($settings['recaptcha_secret_key'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_social_settings" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Social Media Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Maintenance Settings -->
                <div class="dashboard-section" id="maintenance">
                    <h2 class="text-white mb-4">Maintenance & System Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>System Maintenance</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="maintenance_mode" 
                                                   id="maintenance_mode" <?php echo isset($settings['maintenance_mode']) && $settings['maintenance_mode'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="maintenance_mode">
                                                Enable Maintenance Mode
                                                <i class="fas fa-info-circle info-tooltip" title="Site will be accessible only to administrators"></i>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Maintenance Message</label>
                                        <textarea class="form-control" name="maintenance_message" rows="3"><?php echo htmlspecialchars($settings['maintenance_message'] ?? 'Site is currently under maintenance. Please check back later.'); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="enable_error_reporting" 
                                                   id="enable_error_reporting" <?php echo isset($settings['enable_error_reporting']) && $settings['enable_error_reporting'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="enable_error_reporting">
                                                Enable Error Reporting
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Backup Settings</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="enable_backup" 
                                                   id="enable_backup" <?php echo isset($settings['enable_backup']) && $settings['enable_backup'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="enable_backup">
                                                Enable Automatic Backups
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Backup Frequency</label>
                                        <select class="form-select" name="backup_frequency">
                                            <option value="daily" <?php echo ($settings['backup_frequency'] ?? 'daily') === 'daily' ? 'selected' : ''; ?>>Daily</option>
                                            <option value="weekly" <?php echo ($settings['backup_frequency'] ?? '') === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                            <option value="monthly" <?php echo ($settings['backup_frequency'] ?? '') === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Keep Backups (days)</label>
                                        <input type="number" class="form-control" name="keep_backups" 
                                               value="<?php echo htmlspecialchars($settings['keep_backups'] ?? '30'); ?>" min="7" max="365">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Logging & Caching</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="enable_logging" 
                                                   id="enable_logging" <?php echo isset($settings['enable_logging']) && $settings['enable_logging'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="enable_logging">
                                                Enable System Logging
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Log Retention (days)</label>
                                        <input type="number" class="form-control" name="log_retention_days" 
                                               value="<?php echo htmlspecialchars($settings['log_retention_days'] ?? '30'); ?>" min="1" max="90">
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="cache_enabled" 
                                                   id="cache_enabled" <?php echo isset($settings['cache_enabled']) && $settings['cache_enabled'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="cache_enabled">
                                                Enable Caching
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Cache Duration (seconds)</label>
                                        <input type="number" class="form-control" name="cache_duration" 
                                               value="<?php echo htmlspecialchars($settings['cache_duration'] ?? '3600'); ?>" min="60" max="86400">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Cache Management</h5>
                                    <p class="text-muted">Clear system cache to force refresh of cached data.</p>
                                    <div class="mb-3">
                                        <button type="submit" name="clear_cache" class="btn btn-warning w-100">
                                            <i class="fas fa-broom me-2"></i>Clear System Cache
                                        </button>
                                    </div>
                                    <div class="code-preview">
                                        // Cached files will be removed from:<br>
                                        // - cache/<br>
                                        // - tmp/<br>
                                        // - Session data
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_maintenance_settings" class="btn btn-primary">
                                    <i class="fas fa-tools me-2"></i>Save Maintenance Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Notification Settings -->
                <div class="dashboard-section" id="notifications">
                    <h2 class="text-white mb-4">Notification Settings</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Email Notifications</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="email_notifications" 
                                                   id="email_notifications" <?php echo isset($settings['email_notifications']) && $settings['email_notifications'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="email_notifications">
                                                Enable Email Notifications
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Notification Email Template</label>
                                        <select class="form-select" name="notification_email_template">
                                            <option value="default" <?php echo ($settings['notification_email_template'] ?? 'default') === 'default' ? 'selected' : ''; ?>>Default Template</option>
                                            <option value="minimal" <?php echo ($settings['notification_email_template'] ?? '') === 'minimal' ? 'selected' : ''; ?>>Minimal Template</option>
                                            <option value="detailed" <?php echo ($settings['notification_email_template'] ?? '') === 'detailed' ? 'selected' : ''; ?>>Detailed Template</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Other Notifications</h5>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="sms_notifications" 
                                                   id="sms_notifications" <?php echo isset($settings['sms_notifications']) && $settings['sms_notifications'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="sms_notifications">
                                                Enable SMS Notifications
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="push_notifications" 
                                                   id="push_notifications" <?php echo isset($settings['push_notifications']) && $settings['push_notifications'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="push_notifications">
                                                Enable Push Notifications
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="notification_sound" 
                                                   id="notification_sound" <?php echo isset($settings['notification_sound']) && $settings['notification_sound'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notification_sound">
                                                Enable Notification Sound
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>System Notifications</h5>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="notify_new_user" 
                                                   id="notify_new_user" <?php echo isset($settings['notify_new_user']) && $settings['notify_new_user'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notify_new_user">
                                                Notify on New User Registration
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="notify_new_trip" 
                                                   id="notify_new_trip" <?php echo isset($settings['notify_new_trip']) && $settings['notify_new_trip'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notify_new_trip">
                                                Notify on New Trip Creation
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="notify_new_booking" 
                                                   id="notify_new_booking" <?php echo isset($settings['notify_new_booking']) && $settings['notify_new_booking'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notify_new_booking">
                                                Notify on New Booking
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="settings-card">
                                    <h5>Financial Notifications</h5>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="notify_payment_received" 
                                                   id="notify_payment_received" <?php echo isset($settings['notify_payment_received']) && $settings['notify_payment_received'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notify_payment_received">
                                                Notify on Payment Received
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="notify_system_errors" 
                                                   id="notify_system_errors" <?php echo isset($settings['notify_system_errors']) && $settings['notify_system_errors'] === '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="notify_system_errors">
                                                Notify on System Errors
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" name="update_notification_settings" class="btn btn-primary">
                                    <i class="fas fa-bell me-2"></i>Save Notification Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- System Information -->
                <div class="dashboard-section" id="system">
                    <h2 class="text-white mb-4">System Information</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="system-info-card">
                                <h5 class="text-white mb-3">Server Information</h5>
                                <div class="system-info-item">
                                    <span class="system-info-label">PHP Version</span>
                                    <span class="system-info-value"><?php echo phpversion(); ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Web Server</span>
                                    <span class="system-info-value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Server OS</span>
                                    <span class="system-info-value"><?php echo php_uname('s') . ' ' . php_uname('r'); ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">MySQL Version</span>
                                    <span class="system-info-value"><?php echo $conn->server_info; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Max Upload Size</span>
                                    <span class="system-info-value"><?php echo ini_get('upload_max_filesize'); ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Max Execution Time</span>
                                    <span class="system-info-value"><?php echo ini_get('max_execution_time'); ?> seconds</span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Memory Limit</span>
                                    <span class="system-info-value"><?php echo ini_get('memory_limit'); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="system-info-card">
                                <h5 class="text-white mb-3">Application Information</h5>
                                <div class="system-info-item">
                                    <span class="system-info-label">Application Name</span>
                                    <span class="system-info-value">QJ Travels</span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Version</span>
                                    <span class="system-info-value">2.0.0</span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Environment</span>
                                    <span class="system-info-value"><?php echo ($_SERVER['SERVER_NAME'] === 'localhost') ? 'Development' : 'Production'; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Debug Mode</span>
                                    <span class="system-info-value"><?php echo (error_reporting() === 0) ? 'Disabled' : 'Enabled'; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Timezone</span>
                                    <span class="system-info-value"><?php echo date_default_timezone_get(); ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Current Time</span>
                                    <span class="system-info-value"><?php echo date('Y-m-d H:i:s'); ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Session Lifetime</span>
                                    <span class="system-info-value"><?php echo ini_get('session.gc_maxlifetime'); ?> seconds</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="system-info-card">
                                <h5 class="text-white mb-3">Database Information</h5>
                                <div class="system-info-item">
                                    <span class="system-info-label">Database Host</span>
                                    <span class="system-info-value"><?php echo DB_HOST; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Database Name</span>
                                    <span class="system-info-value"><?php echo DB_NAME; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Database Size</span>
                                    <?php
                                    $result = $conn->query("SELECT 
                                        ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb
                                        FROM information_schema.tables 
                                        WHERE table_schema = '" . DB_NAME . "'");
                                    $row = $result->fetch_assoc();
                                    ?>
                                    <span class="system-info-value"><?php echo $row['size_mb'] ?? '0'; ?> MB</span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Total Tables</span>
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "'");
                                    $row = $result->fetch_assoc();
                                    ?>
                                    <span class="system-info-value"><?php echo $row['count'] ?? '0'; ?></span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Database Character Set</span>
                                    <span class="system-info-value"><?php echo $conn->character_set_name(); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="system-info-card">
                                <h5 class="text-white mb-3">System Status</h5>
                                <div class="system-info-item">
                                    <span class="system-info-label">Cache Status</span>
                                    <span class="system-info-value">
                                        <span class="badge <?php echo isset($settings['cache_enabled']) && $settings['cache_enabled'] === '1' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo isset($settings['cache_enabled']) && $settings['cache_enabled'] === '1' ? 'Enabled' : 'Disabled'; ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Maintenance Mode</span>
                                    <span class="system-info-value">
                                        <span class="badge <?php echo isset($settings['maintenance_mode']) && $settings['maintenance_mode'] === '1' ? 'badge-warning' : 'badge-success'; ?>">
                                            <?php echo isset($settings['maintenance_mode']) && $settings['maintenance_mode'] === '1' ? 'Enabled' : 'Disabled'; ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Backup Status</span>
                                    <span class="system-info-value">
                                        <span class="badge <?php echo isset($settings['enable_backup']) && $settings['enable_backup'] === '1' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo isset($settings['enable_backup']) && $settings['enable_backup'] === '1' ? 'Enabled' : 'Disabled'; ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Logging Status</span>
                                    <span class="system-info-value">
                                        <span class="badge <?php echo isset($settings['enable_logging']) && $settings['enable_logging'] === '1' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo isset($settings['enable_logging']) && $settings['enable_logging'] === '1' ? 'Enabled' : 'Disabled'; ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Last Backup</span>
                                    <?php
                                    $backup_files = glob('backups/*.sql');
                                    $last_backup = count($backup_files) > 0 ? max($backup_files) : null;
                                    ?>
                                    <span class="system-info-value">
                                        <?php echo $last_backup ? date('Y-m-d H:i', filemtime($last_backup)) : 'Never'; ?>
                                    </span>
                                </div>
                                <div class="system-info-item">
                                    <span class="system-info-label">Uptime</span>
                                    <span class="system-info-value">
                                        <?php
                                        if (function_exists('sys_getloadavg')) {
                                            $load = sys_getloadavg();
                                            echo $load[0] . ', ' . $load[1] . ', ' . $load[2];
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Backup & Restore -->
                <div class="dashboard-section" id="backup">
                    <h2 class="text-white mb-4">Backup & Restore</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="settings-card">
                                <h5>Create Backup</h5>
                                <p class="text-muted">Create a manual backup of your database.</p>
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label class="form-label">Backup Description (optional)</label>
                                        <input type="text" class="form-control" name="backup_description" placeholder="e.g., Pre-update backup">
                                    </div>
                                    <button type="submit" name="create_backup" class="btn btn-primary w-100">
                                        <i class="fas fa-database me-2"></i>Create Database Backup
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="settings-card">
                                <h5>Existing Backups</h5>
                                <div class="table-responsive">
                                    <table class="table table-dark table-hover">
                                        <thead>
                                            <tr>
                                                <th>Filename</th>
                                                <th>Date</th>
                                                <th>Size</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $backup_files = glob('backups/*.sql');
                                            if (count($backup_files) > 0) {
                                                rsort($backup_files);
                                                foreach ($backup_files as $file) {
                                                    echo '<tr>';
                                                    echo '<td>' . basename($file) . '</td>';
                                                    echo '<td>' . date('Y-m-d H:i', filemtime($file)) . '</td>';
                                                    echo '<td>' . round(filesize($file) / 1024, 2) . ' KB</td>';
                                                    echo '<td>';
                                                    echo '<a href="' . $file . '" class="btn btn-sm btn-info me-1" download><i class="fas fa-download"></i></a>';
                                                    echo '<button class="btn btn-sm btn-danger" onclick="deleteBackup(\'' . basename($file) . '\')"><i class="fas fa-trash"></i></button>';
                                                    echo '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4" class="text-center">No backups found</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Backup Modal -->
    <div class="modal fade" id="backupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Database Backup</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <p>This will create a complete backup of your database. The backup file will be saved in the backups folder.</p>
                        <div class="mb-3">
                            <label class="form-label">Backup Description (optional)</label>
                            <input type="text" class="form-control" name="backup_description" placeholder="e.g., Daily backup">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="create_backup" class="btn btn-primary">Create Backup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reset Settings Modal -->
    <div class="modal fade" id="resetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reset All Settings</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> This will reset all system settings to their default values. This action cannot be undone!
                        </div>
                        <p>To confirm, please type <strong>RESET</strong> in the box below:</p>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="reset_confirmation" placeholder="Type RESET here" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="reset_settings" class="btn btn-danger">Reset All Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for sidebar navigation
        document.querySelectorAll('.sidebar-menu a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Update active class
                    document.querySelectorAll('.sidebar-menu a').forEach(link => {
                        link.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // Test email function
        function testEmail() {
            if (confirm('Send a test email to the notification email address?')) {
                document.querySelector('button[name="test_email"]').click();
            }
        }
        
        // Clear cache function
        function clearCache() {
            if (confirm('Clear all system cache? This will force refresh of cached data.')) {
                document.querySelector('button[name="clear_cache"]').click();
            }
        }
        
        // Delete backup function
        function deleteBackup(filename) {
            if (confirm('Are you sure you want to delete backup: ' + filename + '?')) {
                window.location.href = 'delete_backup.php?file=' + encodeURIComponent(filename);
            }
        }
        
        // Auto-expand textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        });
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Update system time
        function updateSystemTime() {
            const now = new Date();
            document.querySelectorAll('.system-time').forEach(element => {
                element.textContent = now.toLocaleString();
            });
        }
        
        // Update time every second
        setInterval(updateSystemTime, 1000);
        updateSystemTime();
        
        // Handle tab activation on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.dashboard-section');
            const scrollPosition = window.scrollY + 100;
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                const sectionId = section.getAttribute('id');
                
                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    document.querySelectorAll('.sidebar-menu a').forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + sectionId) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>