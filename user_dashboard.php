<?php
session_start();

// require_once 'session_manager.php'; // Add this line
// check_session_expiration(); // Add this line

// if (!check_session_security()) {
//     session_unset();
//     session_destroy();
//     header("Location: login.php?security=violation");
//     exit();
// }
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'connection.php';

$user_id = $_SESSION['user_id'];

// Get user statistics
$stats = [];
$stats['total_trips'] = $conn->query("SELECT COUNT(*) FROM trips WHERE user_id = $user_id")->fetch_row()[0];
$stats['upcoming_trips'] = $conn->query("SELECT COUNT(*) FROM trips WHERE user_id = $user_id AND start_date > NOW()")->fetch_row()[0];
$stats['total_expenses'] = $conn->query("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = $user_id")->fetch_row()[0];
$stats['active_trips'] = $conn->query("SELECT COUNT(*) FROM trips WHERE user_id = $user_id AND status = 'active'")->fetch_row()[0];

// Get user's upcoming trips
$upcoming_trips = $conn->query("
    SELECT id, title, city, country, start_date, end_date, status 
    FROM trips 
    WHERE user_id = $user_id AND start_date > NOW() 
    ORDER BY start_date ASC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get user's recent trips
$recent_trips = $conn->query("
    SELECT id, title, city, country, start_date, end_date, status 
    FROM trips 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get recent expenses
$recent_expenses = $conn->query("
    SELECT e.*, t.title as trip_title 
    FROM expenses e 
    JOIN trips t ON e.trip_id = t.id 
    WHERE e.user_id = $user_id 
    ORDER BY e.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get expense distribution for chart
$expense_distribution = $conn->query("
    SELECT category, SUM(amount) as total 
    FROM expenses 
    WHERE user_id = $user_id 
    GROUP BY category 
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);

// Get favorite destinations
$favorite_destinations = $conn->query("
    SELECT city, country, COUNT(*) as visit_count 
    FROM trips 
    WHERE user_id = $user_id 
    GROUP BY city, country 
    ORDER BY visit_count DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> LOCAL TRIPS - User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.css" rel="stylesheet">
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

        /* Stats cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .stat-card:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .stat-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .stat-card:hover:before {
            opacity: 1;
            animation: shine 1.5s;
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--sunset-coral);
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(10deg);
            color: var(--ocean-blue);
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-card .stat-label {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Quick actions */
        .quick-action {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.05);
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .quick-action:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.2);
            color: inherit;
            text-decoration: none;
        }

        .quick-action i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--ocean-blue);
            transition: all 0.3s ease;
        }

        .quick-action:hover i {
            color: var(--sunset-coral);
            transform: scale(1.1);
        }

        .quick-action .action-label {
            font-weight: 600;
        }

        /* Tables */
        .table-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .table {
            color: var(--white);
        }

        .table th {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 20px rgba(30, 144, 255, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--sunset-coral), var(--ocean-blue));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .btn-primary:hover {
            color: white;
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.5);
        }

        .btn-primary:hover:before {
            opacity: 1;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.875rem;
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

        .badge-info {
            background-color: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
            border: 1px solid #17a2b8;
        }

        /* Charts */
        .chart-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.05);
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
    min-height: 100vh; /* Changed from height to min-height */
    position: sticky;
    top: 0; /* Changed from 80px to 0 */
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

        /* Trip cards */
        .trip-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .trip-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .trip-dates {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Feature highlights */
        .feature-highlight {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .feature-highlight:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--sunset-coral);
            margin-bottom: 15px;
        }

        .quick-stats {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        /* Form controls */
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--accent-color);
            color: var(--white);
            box-shadow: 0 0 0 0.25rem rgba(72, 202, 228, 0.25);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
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

        @keyframes shine {
            0% {
                left: -100%;
            }
            20% {
                left: 100%;
            }
            100% {
                left: 100%;
            }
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

        @media (max-width: 767.98px) {
            .stat-card {
                padding: 15px;
            }
            
            .stat-card .stat-value {
                font-size: 1.5rem;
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
                        <a class="nav-link active" href="user_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_trips.php">My Trips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="recommended_trips.php">Recommendations</a>
</li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_profile.php">Profile</a>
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
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <h5 class="text-white">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h5>
                        <p class="text-white">Travel Enthusiast</p>

                    </div>
                    
                    <h5 class="text-white mb-4">User Menu</h5>
                    <ul class="sidebar-menu">
                        
                        <li><a href="user_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="user_expenses.php"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="trip_itinerary.php"><i class="fas fa-calendar-alt"></i> Itineraries</a></li>
                        <li><a href="user_groups.php"><i class="fas fa-users"></i> Group Trips</a></li>
                        <li><a href="recommended_trips.php"><i class="fas fa-star"></i> Recommendations</a></li>
                        <li><a href="user_profile.php"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="user_settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h2 class="text-white mb-4">Travel Dashboard</h2>
                <div class="d-flex justify-content-between align-items-center mb-4">
   
    <a href="export_user_summary.php" class="btn btn-primary" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Export User Summary PDF
    </a>
</div>
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-route"></i>
                            </div>
                            <div class="stat-value"><?php echo number_format($stats['total_trips']); ?></div>
                            <div class="stat-label">Total Trips</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-value"><?php echo number_format($stats['upcoming_trips']); ?></div>
                            <div class="stat-label">Upcoming Trips</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-value">$<?php echo number_format($stats['total_expenses'], 2); ?></div>
                            <div class="stat-label">Total Expenses</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <div class="stat-value"><?php echo number_format($stats['active_trips']); ?></div>
                            <div class="stat-label">Active Trips</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-section">
                    <h4 class="text-white mb-4">Quick Actions</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="create_trip.php" class="quick-action">
                                <i class="fas fa-plus-circle"></i>
                                <div class="action-label">Create Trip</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="recommended_trips.php" class="quick-action">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="action-label">Discover Places</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="user_expenses.php" class="quick-action">
                                <i class="fas fa-chart-pie"></i>
                                <div class="action-label">Track Expenses</div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="trip_itinerary.php" class="quick-action">
                                <i class="fas fa-calendar-alt"></i>
                                <div class="action-label">Plan Itinerary</div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Upcoming Trips -->
                    <div class="col-md-6">
                        <div class="dashboard-section">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="text-white">Upcoming Trips</h4>
                                <a href="user_trips.php" class="btn btn-primary btn-sm">View All</a>
                            </div>
                            <?php if (!empty($upcoming_trips)): ?>
                                <div class="table-container">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Trip</th>
                                                <th>Destination</th>
                                                <th>Start Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($upcoming_trips as $trip): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($trip['title']); ?></td>
                                                <td><?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($trip['start_date'])); ?></td>
                                                <td>
                                                    <span class="badge badge-warning"><?php echo ucfirst($trip['status']); ?></span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-3x text-white mb-3"></i>
                                    <p class="text-white">No upcoming trips</p>
                                    <a href="create_trip.php" class="btn btn-primary">Plan Your First Trip</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Expenses -->
                    <div class="col-md-6">
                        <div class="dashboard-section">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="text-white">Recent Expenses</h4>
                                <a href="user_expenses.php" class="btn btn-primary btn-sm">View All</a>
                            </div>
                            <?php if (!empty($recent_expenses)): ?>
                                <div class="table-container">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Description</th>
                                                <th>Category</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_expenses as $expense): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($expense['description']); ?></td>
                                                <td>
                                                    <span class="badge badge-primary"><?php echo ucfirst($expense['category']); ?></span>
                                                </td>
                                                <td>$<?php echo number_format($expense['amount'], 2); ?></td>
                                                <td><?php echo date('M j', strtotime($expense['expense_date'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-receipt fa-3x text-white mb-3"></i>
                                    <p class="text-white">No expenses recorded</p>
                                    <a href="user_expenses.php" class="btn btn-primary">Add Expense</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Features Overview -->
                <div class="dashboard-section">
                    <h4 class="text-white mb-4">Travel Features</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="feature-highlight text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <h5>Smart Itinerary</h5>
                                <p class="text-white">Plan your daily activities with our intelligent itinerary planner</p>
                                <a href="user_itineraries.php" class="btn btn-outline-primary btn-sm">Get Started</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-highlight text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <h5>Expense Tracking</h5>
                                <p class="text-white">Track and split expenses with your travel companions</p>
                                <a href="user_expenses.php" class="btn btn-outline-primary btn-sm">Track Expenses</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-highlight text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5>Group Planning</h5>
                                <p class="text-white">Collaborate with friends and split costs easily</p>
                                <a href="user_groups.php" class="btn btn-outline-primary btn-sm">Create Group</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4">Expense Distribution</h4>
                            <div class="chart-container">
                                <canvas id="expenseDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4">Favorite Destinations</h4>
                            <?php if (!empty($favorite_destinations)): ?>
                                <div class="table-container">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Destination</th>
                                                <th>Visit Count</th>
                                                <th>Popularity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($favorite_destinations as $destination): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($destination['city']); ?>, <?php echo htmlspecialchars($destination['country']); ?></td>
                                                <td><?php echo $destination['visit_count']; ?></td>
                                                <td>
                                                    <div class="progress" style="height: 8px; background: rgba(255,255,255,0.1);">
                                                        <div class="progress-bar" style="width: <?php echo ($destination['visit_count'] / max(array_column($favorite_destinations, 'visit_count'))) * 100; ?>%; background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-map-marker-alt fa-3x text-white mb-3"></i>
                                    <p class="text-white">No favorite destinations yet</p>
                                    <p class="text-white">Start planning trips to build your travel history!</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
    <script>
        // Expense Distribution Chart
        const expenseDistributionCtx = document.getElementById('expenseDistributionChart').getContext('2d');
        const expenseDistributionChart = new Chart(expenseDistributionCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($expense_distribution, 'category')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($expense_distribution, 'total')); ?>,
                    backgroundColor: [
                        'rgba(30, 144, 255, 0.7)',
                        'rgba(255, 107, 107, 0.7)',
                        'rgba(144, 238, 144, 0.7)',
                        'rgba(255, 165, 0, 0.7)',
                        'rgba(147, 112, 219, 0.7)',
                        'rgba(255, 192, 203, 0.7)'
                    ],
                    borderColor: [
                        'rgba(30, 144, 255, 1)',
                        'rgba(255, 107, 107, 1)',
                        'rgba(144, 238, 144, 1)',
                        'rgba(255, 165, 0, 1)',
                        'rgba(147, 112, 219, 1)',
                        'rgba(255, 192, 203, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    }
                }
            }
        });

        // Animate elements on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.stat-card, .dashboard-section, .feature-highlight');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            
            elements.forEach(element => {
                element.style.opacity = '0';
                observer.observe(element);
            });
        };

        // Initialize animations on load
        window.addEventListener('load', animateOnScroll);
    </script>
</body>
</html>