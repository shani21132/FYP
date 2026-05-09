<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Get user data
$user_query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $update_query = $conn->prepare("
        UPDATE users 
        SET first_name = ?, last_name = ?, date_of_birth = ?, gender = ?, phone = ?, address = ?, updated_at = NOW() 
        WHERE id = ?
    ");
    
    // Split full name into first and last name
    $name_parts = explode(' ', $full_name, 2);
    $first_name = $name_parts[0];
    $last_name = isset($name_parts[1]) ? $name_parts[1] : '';
    
    $update_query->bind_param("ssssssi", $first_name, $last_name, $date_of_birth, $gender, $phone, $address, $user_id);
    
    if ($update_query->execute()) {
        $success_message = "Profile updated successfully!";
        // Refresh user data
        $user_query->execute();
        $user = $user_query->get_result()->fetch_assoc();
    } else {
        $error_message = "Error updating profile. Please try again.";
    }
}

// Handle Profile Picture Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile_picture'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $file_type = $_FILES['profile_picture']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = 'uploads/profile_pictures/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                // Update database with new profile picture path
                $picture_query = $conn->prepare("UPDATE users SET profile_picture = ?, updated_at = NOW() WHERE id = ?");
                $picture_query->bind_param("si", $upload_path, $user_id);
                
                if ($picture_query->execute()) {
                    $success_message = "Profile picture updated successfully!";
                    // Refresh user data
                    $user_query->execute();
                    $user = $user_query->get_result()->fetch_assoc();
                } else {
                    $error_message = "Error updating profile picture in database.";
                }
            } else {
                $error_message = "Error uploading file. Please try again.";
            }
        } else {
            $error_message = "Only JPG and PNG files are allowed.";
        }
    } else {
        $error_message = "Please select a valid image file.";
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $password_query = $conn->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                $password_query->bind_param("si", $hashed_password, $user_id);
                
                if ($password_query->execute()) {
                    $success_message = "Password changed successfully!";
                } else {
                    $error_message = "Error updating password. Please try again.";
                }
            } else {
                $error_message = "New password must be at least 6 characters long.";
            }
        } else {
            $error_message = "New password and confirm password do not match.";
        }
    } else {
        $error_message = "Current password is incorrect.";
    }
}

// Get user activity logs
$activity_logs = [];
$logs_query = $conn->prepare("
    SELECT action_type, description, created_at 
    FROM system_logs 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$logs_query->bind_param("i", $user_id);
$logs_query->execute();
$logs_result = $logs_query->get_result();
while ($log = $logs_result->fetch_assoc()) {
    $activity_logs[] = $log;
}

// Calculate user stats
$total_trips = $conn->query("SELECT COUNT(*) as count FROM trips WHERE user_id = $user_id")->fetch_assoc()['count'];
$total_expenses = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = $user_id")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile -  LOCAL TRIPS</title>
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
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        .form-select,
select {
    color: #000 !important;
}

.form-select option {
    color: #000 !important;
    background-color: #fff !important;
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
            background-size: cover;
            background-position: center;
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
            padding: 12px 25px;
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

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-2px);
        }

        /* Profile specific styles */
        .profile-header {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-picture-container {
            text-align: center;
            padding: 25px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .profile-picture {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            text-align: center;
            margin: 25px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
        }

        .stat-item {
            padding: 15px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        /* Activity logs */
        .activity-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 12px;
            border-left: 4px solid var(--ocean-blue);
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 25px;
        }

        .breadcrumb-item a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-item.active {
            color: var(--white);
            font-weight: 600;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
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

        /* Account details */
        .account-details {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        .detail-value {
            color: var(--white);
            font-weight: 600;
        }

        /* Form spacing */
        .form-section {
            margin-bottom: 30px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .sidebar {
                height: auto;
                margin-bottom: 20px;
                position: relative;
                top: 0;
            }
            
            .profile-stats {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 767.98px) {
            .profile-picture {
                width: 140px;
                height: 140px;
            }
            
            .stat-item {
                padding: 10px;
            }
            
            .btn-primary, .btn-outline-light {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-section {
                padding: 20px;
            }
            
            .profile-picture-container {
                padding: 20px;
            }
            
            .profile-picture {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#"> LOCAL TRIPS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="user_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_trips.php">My Trips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_locations.php">Locations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user_profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php
$profileImage = (!empty($user['profile_picture'])) ? $user['profile_picture'] : '';
?>
<div class="container py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="sidebar">
                <div class="user-welcome">
                    <div class="user-avatar" style="background-image: url('<?php echo htmlspecialchars($profileImage); ?>');">
                        <?php if (empty($profileImage)): ?>
                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                        <?php endif; ?>
                    </div>

                        <h5 class="text-white">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h5>
                        <p class="text-white">Travel Enthusiast</p>
                    </div>
                    
                    <h5 class="text-white mb-4">User Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="user_expenses.php"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="user_locations.php"><i class="fas fa-map-marked-alt"></i> Discover</a></li>
                        <li><a href="user_profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="user_settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    </ul>

                    <!-- Quick Stats -->
                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $total_trips; ?></div>
                            <div class="stat-label">Total Trips</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">$<?php echo number_format($total_expenses, 0); ?></div>
                            <div class="stat-label">Total Spent</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="user_dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">User Profile</li>
                    </ol>
                </nav>

                <!-- Success/Error Messages -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- User Profile Header -->
                <div class="dashboard-section">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2 class="text-white mb-3">User Profile</h2>
                            <p class="text-white mb-0">Manage your account settings and preferences</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="d-flex gap-3 justify-content-end">
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="fas fa-edit me-2"></i>Edit Profile
                                </button>
                                <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key me-2"></i>Change Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Profile Information -->
                    <div class="col-md-14">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4"><i class="fas fa-user-circle me-2"></i>Profile Information</h4>
                            
                            <?php
$defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($user['username']) . '&background=1E90FF&color=fff&size=150';
$profileImage = !empty($user['profile_picture']) ? $user['profile_picture'] : $defaultAvatar;
?>
<div class="profile-picture-container">
    <img src="<?php echo htmlspecialchars($profileImage); ?>"
         alt="Profile Picture" class="profile-picture" id="profilePicturePreview">
</div>

                                <form method="POST" action="" enctype="multipart/form-data" class="mt-6">
                                    <div class="mb-3">
                                        <label class="form-label">Upload New Picture</label>
                                        <input type="file" class="form-control" name="profile_picture" id="profilePictureInput" accept="image/jpeg,image/jpg,image/png" onchange="previewImage(this)">
                                        <div class="form-text text-white">Allowed formats: JPG, PNG (Max: 2MB)</div>
                                    </div>
                                    <button type="submit" name="update_profile_picture" class="btn btn-primary w-100 py-2">
                                        <i class="fas fa-upload me-2"></i>Update Picture
                                    </button>
                                </form>
                            </div>

                            <div class="account-details col-md-14">
                                <h6 class="text-white mb-3"><i class="fas fa-info-circle me-2"></i>Account Details</h6>
                                <div class="detail-item">
                                    <span class="detail-label">Username:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($user['username']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Email:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Role:</span>
                                    <span class="detail-value text-capitalize"><?php echo htmlspecialchars($user['role']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Status:</span>
                                    <span class="detail-value text-success text-capitalize"><?php echo htmlspecialchars($user['status']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Member Since:</span>
                                    <span class="detail-value"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                                </div>
                                <?php if ($user['last_login']): ?>
                                <div class="detail-item">
                                    <span class="detail-label">Last Login:</span>
                                    <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($user['last_login'])); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="col-md-14">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4"><i class="fas fa-user-edit me-2"></i>Personal Information</h4>
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="full_name" 
                                               value="<?php echo htmlspecialchars(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))); ?>" 
                                               required placeholder="Enter your full name">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($user['date_of_birth'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo (isset($user['gender']) && $user['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo (isset($user['gender']) && $user['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                            <option value="other" <?php echo (isset($user['gender']) && $user['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" name="phone" 
                                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+1234567890">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="address" rows="3" placeholder="Enter your complete address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="update_profile" class="btn btn-primary px-4">
                                            <i class="fas fa-save me-2"></i>Update Profile
                                        </button>
                                        <button type="reset" class="btn btn-outline-light ms-2">
                                            <i class="fas fa-undo me-2"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Recent Activity -->
                        <div class="dashboard-section">
                            <h4 class="text-white mb-14"><i class="fas fa-history me-2"></i>Recent Activity</h4>
                            <?php if (!empty($activity_logs)): ?>
                                <div class="activity-logs">
                                    <?php foreach ($activity_logs as $log): ?>
                                        <div class="activity-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="text-white mb-1"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['action_type']))); ?></h6>
                                                    <p class="text-white mb-0 small"><?php echo htmlspecialchars($log['description']); ?></p>
                                                </div>
                                                <small class="text-white"><?php echo date('M j, g:i A', strtotime($log['created_at'])); ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-history fa-3x text-white mb-3"></i>
                                    <p class="text-white">No recent activity found</p>
                                    <small class="text-white">Your activities will appear here</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: rgba(10, 25, 47, 0.95); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="modal-header">
                    <h5 class="modal-title text-white"><i class="fas fa-edit me-2"></i>Edit Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" 
                                       value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" placeholder="Enter first name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" 
                                       value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" placeholder="Enter last name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required placeholder="Enter email address">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Enter phone number">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control" name="bio" rows="3" placeholder="Tell us about yourself"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background: rgba(10, 25, 47, 0.95); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="modal-header">
                    <h5 class="modal-title text-white"><i class="fas fa-key me-2"></i>Change Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required placeholder="Enter current password">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" required minlength="6" placeholder="Enter new password">
                            <div class="form-text text-white">Password must be at least 6 characters long</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" required minlength="6" placeholder="Confirm new password">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        function previewImage(input) {
            const preview = document.getElementById('profilePicturePreview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const passwordForm = this.querySelector('input[name="new_password"]');
                    if (passwordForm) {
                        const newPassword = this.querySelector('input[name="new_password"]').value;
                        const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
                        
                        if (newPassword !== confirmPassword) {
                            e.preventDefault();
                            alert('New password and confirm password do not match.');
                        }
                    }
                });
            });
        });

        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>