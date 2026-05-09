<?php
session_start();
require_once 'connection.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Get all published trips with user information
$trips_query = "
    SELECT t.*, u.username as creator_name, 
           COUNT(DISTINCT tm.user_id) as member_count,
           COUNT(DISTINCT te.id) as expense_count,
           COALESCE(SUM(te.amount), 0) as total_expenses
    FROM trips t 
    LEFT JOIN users u ON t.user_id = u.id 
    LEFT JOIN trip_members tm ON t.id = tm.trip_id 
    LEFT JOIN trip_expenses te ON t.id = te.trip_id 
    WHERE t.status = 'published'
    GROUP BY t.id 
    ORDER BY t.created_at DESC
";

$trips = $conn->query($trips_query)->fetch_all(MYSQLI_ASSOC);

// Get trip categories for filtering
$categories = $conn->query("SELECT DISTINCT category FROM trips WHERE category IS NOT NULL AND category != ''")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Trips -  LOCAL TRIPS</title>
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        /* Navbar */
        .navbar {
            padding: 20px 0;
            transition: all 0.5s ease;
            background: rgba(10, 25, 47, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--white) !important;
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

        /* Hero Section */
        .hero {
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 120px 0 50px;
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.8);
            animation: fadeInUp 1s ease 0.2s both;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            color: white;
            border: none;
            padding: 12px 30px;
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

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 30px;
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

        /* Filters Section */
        .filters {
            padding: 40px 0;
            background: rgba(10, 25, 47, 0.3);
        }

        .filter-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--white);
            border-radius: 10px;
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

        /* Trips Grid Section */
        .trips-grid {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .trip-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            height: 100%;
        }

        .trip-card:before {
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
            z-index: 1;
        }

        .trip-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .trip-card:hover:before {
            opacity: 1;
            animation: shine 1.5s;
        }

        .trip-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .trip-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent, rgba(10, 25, 47, 0.9));
            display: flex;
            align-items: flex-end;
            padding: 20px;
            z-index: 2;
        }

        .trip-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 107, 107, 0.9);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 3;
        }

        .trip-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 5px;
            line-height: 1.3;
        }

        .trip-location {
            color: var(--accent-color);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .trip-content {
            padding: 25px;
            position: relative;
            z-index: 2;
        }

        .trip-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .trip-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .trip-meta-item {
            text-align: center;
            flex: 1;
        }

        .trip-meta-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--sunset-coral);
            display: block;
        }
        .form-select,
select {
    color: #000 !important;
}

.form-select option {
    color: #000 !important;
    background-color: #fff !important;
}


        .trip-meta-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .trip-dates {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .date-item {
            text-align: center;
            flex: 1;
        }

        .date-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 5px;
        }

        .date-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--white);
        }

        .trip-creator {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .creator-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .creator-info {
            flex: 1;
        }

        .creator-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 2px;
        }

        .creator-role {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            text-align: center;
            background: rgba(10, 25, 47, 0.3);
        }

        .stat-item {
            padding: 30px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            text-align: center;
            background: rgba(10, 25, 47, 0.3);
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Footer */
        .footer {
            background: rgba(10, 25, 47, 0.95);
            padding: 60px 0 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--white);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .footer-links h5 {
            color: var(--white);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-color);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--ocean-blue);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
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

        /* No Results State */
        .no-results {
            text-align: center;
            padding: 80px 20px;
        }

        .no-results-icon {
            font-size: 4rem;
            color: rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
        }

        .no-results-title {
            font-size: 1.5rem;
            color: var(--white);
            margin-bottom: 10px;
        }

        .no-results-description {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .trip-card {
                margin-bottom: 20px;
            }

            .trip-meta {
                flex-direction: column;
                gap: 15px;
            }

            .trip-meta-item {
                text-align: left;
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }

            .trip-dates {
                flex-direction: column;
                gap: 10px;
            }

            .date-item {
                text-align: left;
                display: flex;
                justify-content: space-between;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .btn-primary,
            .btn-outline-light {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            .filter-card {
                padding: 20px;
            }

            .trip-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"> LOCAL TRIPS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="trips.php">Explore Trips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_locations.php">Destinations</a>
                    </li>
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="user_dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="user_trips.php">My Trips</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Explore Amazing Trips</h1>
                <p class="hero-subtitle">Discover incredible travel experiences created by our community of adventurers</p>
                <div class="hero-buttons">
                    <?php if ($is_logged_in): ?>
                        <a href="create_trip.php" class="btn btn-primary me-3">
                            <i class="fas fa-plus-circle me-2"></i>Create Your Trip
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary me-3">
                            <i class="fas fa-user-plus me-2"></i>Join to Create Trips
                        </a>
                    <?php endif; ?>
                    <a href="#trips" class="btn btn-outline-light">
                        <i class="fas fa-search me-2"></i>Browse Trips
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters">
        <div class="container">
            <div class="filter-card">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label"><i class="fas fa-search me-2"></i>Search Trips</label>
                        <input type="text" class="form-control" id="search-input" placeholder="Search by title, location, or description...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-tag me-2"></i>Category</label>
                        <select class="form-select" id="category-filter">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category['category']); ?>">
                                    <?php echo htmlspecialchars($category['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-sort me-2"></i>Sort By</label>
                        <select class="form-select" id="sort-filter">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="members">Most Members</option>
                            <option value="expenses">Highest Budget</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="resetFilters()">
                            <i class="fas fa-refresh me-2"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trips Grid Section -->
    <section class="trips-grid" id="trips">
        <div class="container">
            <h2 class="section-title">Featured Trips</h2>
            
            <div id="trips-container">
                <div class="row" id="trips-grid">
                    <?php if (!empty($trips)): ?>
                        <?php foreach ($trips as $trip): ?>
                            <div class="col-lg-4 col-md-6 mb-4 trip-item" 
                                 data-title="<?php echo strtolower(htmlspecialchars($trip['title'])); ?>"
                                 data-category="<?php echo strtolower(htmlspecialchars($trip['category'])); ?>"
                                 data-date="<?php echo strtotime($trip['created_at']); ?>"
                                 data-members="<?php echo $trip['member_count'] + 1; ?>"
                                 data-expenses="<?php echo $trip['total_expenses']; ?>">
                                <div class="trip-card">
                                    <div class="trip-image" style="background-image: url('<?php echo $trip['image_url'] ?: 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'; ?>');">
                                        <?php if ($trip['category']): ?>
                                            <span class="trip-category"><?php echo htmlspecialchars($trip['category']); ?></span>
                                        <?php endif; ?>
                                        <div class="trip-overlay">
                                            <div>
                                                <h4 class="trip-title"><?php echo htmlspecialchars($trip['title']); ?></h4>
                                                <p class="trip-location">
                                                    <i class="fas fa-map-marker-alt me-1"></i> 
                                                    <?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="trip-content">
                                        <p class="trip-description"><?php echo htmlspecialchars($trip['description']); ?></p>
                                        
                                        <div class="trip-creator">
                                            <div class="creator-avatar">
                                                <?php echo strtoupper(substr($trip['creator_name'], 0, 1)); ?>
                                            </div>
                                            <div class="creator-info">
                                                <div class="creator-name"><?php echo htmlspecialchars($trip['creator_name']); ?></div>
                                                <div class="creator-role">Trip Creator</div>
                                            </div>
                                        </div>
                                        
                                        <div class="trip-dates">
                                            <div class="date-item">
                                                <div class="date-label">Start Date</div>
                                                <div class="date-value"><?php echo date('M j, Y', strtotime($trip['start_date'])); ?></div>
                                            </div>
                                            <div class="date-item">
                                                <div class="date-label">End Date</div>
                                                <div class="date-value"><?php echo date('M j, Y', strtotime($trip['end_date'])); ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="trip-meta">
                                            <div class="trip-meta-item">
                                                <span class="trip-meta-value"><?php echo $trip['member_count'] + 1; ?></span>
                                                <span class="trip-meta-label">Members</span>
                                            </div>
                                            <div class="trip-meta-item">
                                                <span class="trip-meta-value"><?php echo $trip['expense_count']; ?></span>
                                                <span class="trip-meta-label">Expenses</span>
                                            </div>
                                            <div class="trip-meta-item">
                                                <span class="trip-meta-value">$<?php echo number_format($trip['total_expenses'], 0); ?></span>
                                                <span class="trip-meta-label">Total</span>
                                            </div>
                                        </div>
                                        
                                        <div class="d-grid gap-2">
                                            <?php if ($is_logged_in): ?>
                                                <a href="user_trips.php?trip_id=<?php echo $trip['id']; ?>" class="btn btn-primary">
                                                    <i class="fas fa-eye me-2"></i>View Trip Details
                                                </a>
                                            <?php else: ?>
                                                <a href="login.php" class="btn btn-primary">
                                                    <i class="fas fa-sign-in-alt me-2"></i>Login to View
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="no-results">
                                <div class="no-results-icon">
                                    <i class="fas fa-compass"></i>
                                </div>
                                <h3 class="no-results-title">No Trips Available</h3>
                                <p class="no-results-description">Be the first to create an amazing trip and share it with the community!</p>
                                <?php if ($is_logged_in): ?>
                                    <a href="create_trip.php" class="btn btn-primary">
                                        <i class="fas fa-plus-circle me-2"></i>Create First Trip
                                    </a>
                                <?php else: ?>
                                    <a href="register.php" class="btn btn-primary">
                                        <i class="fas fa-user-plus me-2"></i>Join to Create
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($trips); ?></div>
                        <div class="stat-label">Active Trips</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <?php
                        $total_members = 0;
                        foreach ($trips as $trip) {
                            $total_members += $trip['member_count'] + 1;
                        }
                        ?>
                        <div class="stat-number"><?php echo $total_members; ?></div>
                        <div class="stat-label">Travelers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <?php
                        $total_expenses = 0;
                        foreach ($trips as $trip) {
                            $total_expenses += $trip['total_expenses'];
                        }
                        ?>
                        <div class="stat-number">$<?php echo number_format($total_expenses, 0); ?></div>
                        <div class="stat-label">Total Budget</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <?php
                        $countries = array_unique(array_column($trips, 'country'));
                        ?>
                        <div class="stat-number"><?php echo count($countries); ?></div>
                        <div class="stat-label">Countries</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2 class="cta-title">Ready to Start Your Adventure?</h2>
            <p class="cta-subtitle">Join our community of travelers and create unforgettable memories</p>
            <div class="cta-buttons">
                <?php if ($is_logged_in): ?>
                    <a href="create_trip.php" class="btn btn-primary me-3">
                        <i class="fas fa-plus-circle me-2"></i>Create New Trip
                    </a>
                    <a href="user_trips.php" class="btn btn-outline-light">
                        <i class="fas fa-suitcase me-2"></i>My Trips
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary me-3">
                        <i class="fas fa-user-plus me-2"></i>Sign Up Free
                    </a>
                    <a href="login.php" class="btn btn-outline-light">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand"> LOCAL TRIPS</div>
                    <p class="footer-description">Making travel planning effortless and memorable. Discover, plan, and share your adventures with the world.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.twitter.com/" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Company</h5>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Support</h5>
                        <ul>
                            <li><a href="#">For Help</a></li>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Features</h5>
                        <ul>
                            <li><a href="#">Foods</a></li>
                            <li><a href="#">Hotels</a></li>
                            <li><a href="#">Transport</a></li>
                            <li><a href="#">Shopping</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Places</h5>
                        <ul>
                            <li><a href="#">Mountains and North areas to visit</a></li>
                            <li><a href="#">Sea side trips</a></li>
                            <li><a href="#">Historical Trips</a></li>
                            <li><a href="#">Adventures and Trekking </a></li>
                            <li><a href="#">Desert and Safari </a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025  LOCAL TRIPS. All rights reserved. | Designed by BC210400982 Qadeer Ajmal for Local Tours</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(10, 25, 47, 0.98)';
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.3)';
            } else {
                navbar.style.background = 'rgba(10, 25, 47, 0.95)';
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Filter functionality
        function filterTrips() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const categoryFilter = document.getElementById('category-filter').value.toLowerCase();
            const sortBy = document.getElementById('sort-filter').value;
            
            const tripItems = document.querySelectorAll('.trip-item');
            let visibleCount = 0;
            
            tripItems.forEach(item => {
                const title = item.getAttribute('data-title');
                const category = item.getAttribute('data-category');
                const date = parseInt(item.getAttribute('data-date'));
                const members = parseInt(item.getAttribute('data-members'));
                const expenses = parseFloat(item.getAttribute('data-expenses'));
                
                const matchesSearch = title.includes(searchTerm) || searchTerm === '';
                const matchesCategory = category.includes(categoryFilter) || categoryFilter === '';
                
                if (matchesSearch && matchesCategory) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show no results message if no trips match
            const noResults = document.querySelector('.no-results');
            const tripsGrid = document.getElementById('trips-grid');
            
            if (visibleCount === 0 && !noResults) {
                tripsGrid.innerHTML = `
                    <div class="col-12">
                        <div class="no-results">
                            <div class="no-results-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3 class="no-results-title">No Trips Found</h3>
                            <p class="no-results-description">Try adjusting your search criteria or browse all trips</p>
                            <button class="btn btn-primary" onclick="resetFilters()">
                                <i class="fas fa-refresh me-2"></i>Reset Filters
                            </button>
                        </div>
                    </div>
                `;
            }
            
            // Sort trips
            sortTrips(sortBy);
        }

        function sortTrips(sortBy) {
            const tripsGrid = document.getElementById('trips-grid');
            const tripItems = Array.from(document.querySelectorAll('.trip-item'));
            
            tripItems.sort((a, b) => {
                switch (sortBy) {
                    case 'newest':
                        return parseInt(b.getAttribute('data-date')) - parseInt(a.getAttribute('data-date'));
                    case 'oldest':
                        return parseInt(a.getAttribute('data-date')) - parseInt(b.getAttribute('data-date'));
                    case 'members':
                        return parseInt(b.getAttribute('data-members')) - parseInt(a.getAttribute('data-members'));
                    case 'expenses':
                        return parseFloat(b.getAttribute('data-expenses')) - parseFloat(a.getAttribute('data-expenses'));
                    default:
                        return 0;
                }
            });
            
            // Reappend sorted items
            tripItems.forEach(item => {
                tripsGrid.appendChild(item);
            });
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('category-filter').value = '';
            document.getElementById('sort-filter').value = 'newest';
            filterTrips();
        }

        // Event listeners for filters
        document.getElementById('search-input').addEventListener('input', filterTrips);
        document.getElementById('category-filter').addEventListener('change', filterTrips);
        document.getElementById('sort-filter').addEventListener('change', filterTrips);

        // Animation on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.trip-card, .stat-item');
            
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
        window.addEventListener('load', () => {
            animateOnScroll();
        });
    </script>
</body>
</html>