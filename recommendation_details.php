<?php
session_start();
require_once 'connection.php';
require_once 'recommendation_engine.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$trip_id = $_GET['id'] ?? 0;

if (!$trip_id) {
    header("Location: recommended_trips.php");
    exit();
}

// Get trip details
$trip_query = $conn->prepare("SELECT * FROM recommended_trips WHERE id = ?");
$trip_query->bind_param("i", $trip_id);
$trip_query->execute();
$trip = $trip_query->get_result()->fetch_assoc();

if (!$trip) {
    header("Location: recommended_trips.php");
    exit();
}

// Get recommendation engine for context
$recommendation_engine = new TripRecommendationEngine($conn, $user_id);
$user_preferences = $recommendation_engine->getUserPreferences();

// Handle Add to My Trips
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_my_trips'])) {
    $title = $trip['title'];
    $city = $trip['city'];
    $country = $trip['country'];
    $description = $trip['description'];
    $budget = ($trip['min_budget'] + $trip['max_budget']) / 2;
    
    // Calculate dates based on duration
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime("+{$trip['duration']} days"));
    
    $insert_query = $conn->prepare("
        INSERT INTO trips (user_id, title, description, city, country, start_date, end_date, budget, category, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'planning')
    ");
    $insert_query->bind_param(
        "isssssdds", 
        $user_id, 
        $title, 
        $description, 
        $city, 
        $country, 
        $start_date, 
        $end_date, 
        $budget, 
        $trip['category']
    );
    
    if ($insert_query->execute()) {
        $success_message = "Trip added to your travel plans successfully!";
        $new_trip_id = $conn->insert_id;
        
        // Increment popularity
        $conn->query("UPDATE recommended_trips SET popularity = popularity + 1 WHERE id = $trip_id");
    } else {
        $error_message = "Error adding trip to your plans. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($trip['title']); ?> -  LOCAL TRIPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reuse exact same styles from user_dashboard.php */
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

        /* Include all the same CSS from user_dashboard.php */
        /* ... (copy all CSS styles from user_dashboard.php) ... */
        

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
        .trip-hero {
            height: 400px;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            position: relative;
            margin-bottom: 30px;
        }
        
        .trip-hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent, rgba(10, 25, 47, 0.9));
            border-radius: 15px;
            display: flex;
            align-items: flex-end;
            padding: 30px;
        }
        
        .itinerary-day {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid var(--ocean-blue);
        }
    </style>
</head>
<body>
    <!-- Navbar - Same as user_dashboard.php -->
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
                    
                    <h5 class="text-white mb-4">Trip Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="recommended_trips.php" class="active"><i class="fas fa-star"></i> Recommendations</a></li>
                        <li><a href="user_locations.php"><i class="fas fa-map-marked-alt"></i> Discover</a></li>
                    </ul>
                    
                    <!-- Quick Actions -->
                    <div class="mt-4">
                        <a href="recommended_trips.php" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-arrow-left me-2"></i>Back to Recommendations
                        </a>
                        <?php if (isset($new_trip_id)): ?>
                            <a href="trip_itinerary.php?trip_id=<?php echo $new_trip_id; ?>" class="btn btn-success w-100">
                                <i class="fas fa-calendar-alt me-2"></i>Plan Itinerary
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Trip Hero Section -->
                <div class="trip-hero" style="background-image: url('<?php echo htmlspecialchars($trip['image']); ?>');">
                    <div class="trip-hero-overlay">
                        <div>
                            <h1 class="text-white"><?php echo htmlspecialchars($trip['title']); ?></h1>
                            <p class="text-light mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?>
                                • <i class="fas fa-calendar me-1"></i><?php echo $trip['duration']; ?> days
                                • <i class="fas fa-tag me-1"></i><?php echo ucfirst($trip['category']); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Trip Details -->
                    <div class="col-md-8">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4">Trip Overview</h4>
                            <p class="text-light mb-4"><?php echo htmlspecialchars($trip['description']); ?></p>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="stat-card">
                                        <div class="stat-icon">
                                            <i class="fas fa-dollar-sign"></i>
                                        </div>
                                        <div class="stat-value">$<?php echo number_format($trip['min_budget'], 0); ?> - $<?php echo number_format($trip['max_budget'], 0); ?></div>
                                        <div class="stat-label">Estimated Budget</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="stat-card">
                                        <div class="stat-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="stat-value"><?php echo $trip['duration']; ?> days</div>
                                        <div class="stat-label">Trip Duration</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="quick-stats">
                                        <h6 class="text-white mb-3">Best Season</h6>
                                        <span class="badge badge-info"><?php echo ucfirst($trip['season']); ?></span>
                                        <?php if ($trip['season'] == 'all'): ?>
                                            <small class="text-white d-block mt-1">Year-round destination</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="quick-stats">
                                        <h6 class="text-white mb-3">Popularity</h6>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-users text-warning me-2"></i>
                                            <span><?php echo $trip['popularity']; ?> travelers</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Itinerary -->
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4">Suggested Itinerary</h4>
                            <?php
                            $itinerary_lines = explode("\n", $trip['itinerary']);
                            $day_count = 1;
                            foreach ($itinerary_lines as $line):
                                if (trim($line) && strpos($line, 'Day') === 0):
                            ?>
                            <div class="itinerary-day">
                                <h6 class="text-white mb-2"><?php echo htmlspecialchars(trim($line)); ?></h6>
                                <p class="text-white mb-0">Detailed activities and experiences for this day of your trip.</p>
                            </div>
                            <?php
                                    $day_count++;
                                endif;
                            endforeach;
                            ?>
                        </div>
                    </div>

                    <!-- Sidebar - Actions & Info -->
                    <div class="col-md-4">
                        <!-- Add to My Trips -->
                        <div class="dashboard-section">
                            <h5 class="text-white mb-3">Plan This Trip</h5>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Trip Budget</label>
                                    <select class="form-select" name="budget_option">
                                        <option value="min">Budget: $<?php echo number_format($trip['min_budget'], 0); ?></option>
                                        <option value="mid" selected>Mid-range: $<?php echo number_format(($trip['min_budget'] + $trip['max_budget']) / 2, 0); ?></option>
                                        <option value="max">Luxury: $<?php echo number_format($trip['max_budget'], 0); ?></option>
                                    </select>
                                </div>
                                <button type="submit" name="add_to_my_trips" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-plus-circle me-2"></i>Add to My Trips
                                </button>
                            </form>
                        </div>

                        <!-- Why Recommended -->
                        <div class="dashboard-section">
                            <h5 class="text-white mb-3">Why This Trip Matches You</h5>
                            <?php
                            $recommendation_reason = $recommendation_engine->generateRecommendationReason(
                                $trip, 
                                $user_preferences, 
                                $recommendation_engine->getCurrentSeason()
                            );
                            ?>
                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb me-2"></i>
                                <?php echo $recommendation_reason; ?>
                            </div>
                            
                            <div class="quick-stats">
                                <small class="text-white d-block mb-2">Your travel preferences:</small>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge badge-primary"><?php echo ucfirst($user_preferences['preferred_category']); ?></span>
                                    <span class="badge badge-success">$<?php echo number_format($user_preferences['avg_budget'], 0); ?> avg</span>
                                    <span class="badge badge-info"><?php echo $user_preferences['avg_duration']; ?> days avg</span>
                                </div>
                            </div>
                        </div>

                        <!-- Cost Breakdown -->
                        <div class="dashboard-section">
                            <h5 class="text-white mb-3">Estimated Cost Breakdown</h5>
                            <div class="quick-stats">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white">Accommodation:</span>
                                    <span class="text-white">$<?php echo number_format($trip['min_budget'] * 0.4, 0); ?> - $<?php echo number_format($trip['max_budget'] * 0.4, 0); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white">Activities:</span>
                                    <span class="text-white">$<?php echo number_format($trip['min_budget'] * 0.3, 0); ?> - $<?php echo number_format($trip['max_budget'] * 0.3, 0); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white">Food & Transport:</span>
                                    <span class="text-white">$<?php echo number_format($trip['min_budget'] * 0.2, 0); ?> - $<?php echo number_format($trip['max_budget'] * 0.2, 0); ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-white">Miscellaneous:</span>
                                    <span class="text-white">$<?php echo number_format($trip['min_budget'] * 0.1, 0); ?> - $<?php echo number_format($trip['max_budget'] * 0.1, 0); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>