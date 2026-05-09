<?php
session_start();
require_once 'connection.php';
require_once 'recommendation_engine.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$recommendation_engine = new TripRecommendationEngine($conn, $user_id);

// Get filters from request
$filters = [
    'category' => $_GET['category'] ?? '',
    'min_budget' => $_GET['min_budget'] ?? '',
    'max_budget' => $_GET['max_budget'] ?? '',
    'duration' => $_GET['duration'] ?? '',
    'season' => $_GET['season'] ?? '',
    'search' => $_GET['search'] ?? ''
];

// Get recommended trips
$recommended_trips = $recommendation_engine->getRecommendedTrips($filters);

// Pagination
$per_page = 12;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$total_trips = count($recommended_trips);
$total_pages = ceil($total_trips / $per_page);
$offset = ($current_page - 1) * $per_page;
$paginated_trips = array_slice($recommended_trips, $offset, $per_page);

// Get user preferences for display
$user_preferences = $recommendation_engine->getUserPreferences();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> LOCAL TRIPS - Trip Recommendations</title>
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
        
    /* :root {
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
        } */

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

        /* Additional styles for recommendation page */
        .recommendation-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }
        
        .match-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
        }
        
        .match-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        
        .match-high { background: #28a745; }
        .match-medium { background: #ffc107; }
        .match-low { background: #dc3545; }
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
                        <a class="nav-link" href="user_expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_locations.php">Locations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="recommended_trips.php">Recommendations</a>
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
            <!-- Sidebar - Same as user_dashboard.php -->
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
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="user_expenses.php"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="user_locations.php"><i class="fas fa-map-marked-alt"></i> Discover</a></li>
                        <li><a href="recommended_trips.php" class="active"><i class="fas fa-star"></i> Recommendations</a></li>
                        <li><a href="trip_itinerary.php"><i class="fas fa-calendar-alt"></i> Itineraries</a></li>
                        <li><a href="user_groups.php"><i class="fas fa-users"></i> Group Trips</a></li>
                        <li><a href="user_profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Hero Section -->
                <div class="dashboard-section">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="text-white mb-2">Personalized Trip Recommendations</h2>
                            <p class="text-white mb-0">
                                Discover trips tailored to your travel style and preferences
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="quick-stats">
                                <small class="text-white">Based on your profile:</small>
                                <div class="d-flex gap-3 mt-1">
                                    <span class="badge badge-primary"><?php echo ucfirst($user_preferences['preferred_category']); ?></span>
                                    <span class="badge badge-success">$<?php echo number_format($user_preferences['avg_budget'], 0); ?> avg</span>
                                    <span class="badge badge-info"><?php echo $user_preferences['avg_duration']; ?> days</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="dashboard-section">
                    <h4 class="text-white mb-4">Filter Recommendations</h4>
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <option value="mountains" <?php echo ($filters['category'] == 'mountains') ? 'selected' : ''; ?>>Mountains</option>
                                <option value="beaches" <?php echo ($filters['category'] == 'beaches') ? 'selected' : ''; ?>>Beaches</option>
                                <option value="city" <?php echo ($filters['category'] == 'city') ? 'selected' : ''; ?>>City</option>
                                <option value="nature" <?php echo ($filters['category'] == 'nature') ? 'selected' : ''; ?>>Nature</option>
                                <option value="adventure" <?php echo ($filters['category'] == 'adventure') ? 'selected' : ''; ?>>Adventure</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Min Budget</label>
                            <input type="number" class="form-control" name="min_budget" placeholder="$0" value="<?php echo htmlspecialchars($filters['min_budget']); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Max Budget</label>
                            <input type="number" class="form-control" name="max_budget" placeholder="$5000" value="<?php echo htmlspecialchars($filters['max_budget']); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Duration (days)</label>
                            <input type="number" class="form-control" name="duration" placeholder="e.g., 7" value="<?php echo htmlspecialchars($filters['duration']); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Season</label>
                            <select class="form-select" name="season">
                                <option value="all">All Seasons</option>
                                <option value="spring" <?php echo ($filters['season'] == 'spring') ? 'selected' : ''; ?>>Spring</option>
                                <option value="summer" <?php echo ($filters['season'] == 'summer') ? 'selected' : ''; ?>>Summer</option>
                                <option value="autumn" <?php echo ($filters['season'] == 'autumn') ? 'selected' : ''; ?>>Autumn</option>
                                <option value="winter" <?php echo ($filters['season'] == 'winter') ? 'selected' : ''; ?>>Winter</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" placeholder="Search destinations..." value="<?php echo htmlspecialchars($filters['search']); ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Apply Filters
                            </button>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <a href="recommended_trips.php" class="btn btn-outline-light w-100">
                                <i class="fas fa-refresh me-2"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Results Section -->
                <div class="dashboard-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="text-white">
                            <?php echo $total_trips; ?> Recommended Trips
                            <?php if (!empty(array_filter($filters))): ?>
                                <small class="text-white">(Filtered)</small>
                            <?php endif; ?>
                        </h4>
                        <div class="text-white">
                            Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
                        </div>
                    </div>

                    <?php if (empty($paginated_trips)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-compass fa-3x text-white mb-3"></i>
                            <h5 class="text-white">No trips found</h5>
                            <p class="text-white">Try adjusting your filters or search terms</p>
                            <a href="recommended_trips.php" class="btn btn-primary">Show All Recommendations</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($paginated_trips as $trip): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="destination-card position-relative">
                                        <?php if ($trip['recommendation_score'] > 80): ?>
                                            <span class="recommendation-badge">
                                                <i class="fas fa-crown me-1"></i>Top Pick
                                            </span>
                                        <?php endif; ?>
                                        
                                        <div class="destination-image" style="background-image: url('<?php echo htmlspecialchars($trip['image']); ?>');">
                                            <div class="destination-overlay">
                                                <div>
                                                    <h5 class="destination-title"><?php echo htmlspecialchars($trip['title']); ?></h5>
                                                    <p class="destination-location">
                                                        <i class="fas fa-map-marker-alt me-1"></i>
                                                        <?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="destination-content">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge badge-primary"><?php echo ucfirst($trip['category']); ?></span>
                                                <div class="match-indicator">
                                                    <?php if ($trip['recommendation_score'] > 70): ?>
                                                        <span class="match-dot match-high"></span>
                                                        <small>High Match</small>
                                                    <?php elseif ($trip['recommendation_score'] > 50): ?>
                                                        <span class="match-dot match-medium"></span>
                                                        <small>Good Match</small>
                                                    <?php else: ?>
                                                        <span class="match-dot match-low"></span>
                                                        <small>Fair Match</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <p class="destination-description small">
                                                <?php echo htmlspecialchars(substr($trip['description'], 0, 100)); ?>...
                                            </p>
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <small class="text-success">
                                                    <i class="fas fa-dollar-sign me-1"></i>
                                                    $<?php echo number_format($trip['min_budget'], 0); ?> - $<?php echo number_format($trip['max_budget'], 0); ?>
                                                </small>
                                                <small class="text-info">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo $trip['duration']; ?> days
                                                </small>
                                            </div>
                                            
                                            <small class="text-warning d-block mb-2">
                                                <i class="fas fa-info-circle me-1"></i>
                                                <?php echo $trip['recommendation_reason']; ?>
                                            </small>
                                            
                                            <div class="d-flex gap-2">
                                                <a href="recommendation_details.php?id=<?php echo $trip['id']; ?>" class="btn btn-primary btn-sm flex-fill">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                                <form method="POST" action="add_to_my_trips.php" class="d-inline">
                                                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Trip recommendations pagination">
                                <ul class="pagination justify-content-center">
                                    <?php if ($current_page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page - 1])); ?>">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($current_page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page + 1])); ?>">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>