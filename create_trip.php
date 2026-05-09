<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// FIX: Ensure user_id is valid integer for FK
$user_id = intval($_SESSION['user_id']);

$error_message = '';
$success_message = '';

// Handle trip creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // FIX: Make budget safely numeric
    $budget = isset($_POST['budget']) ? floatval($_POST['budget']) : 0;

    // Validate inputs
    if (empty($title) || empty($city) || empty($country) || empty($start_date) || empty($end_date)) {
        $error_message = "Please fill in all required fields.";
    } elseif ($start_date > $end_date) {
        $error_message = "End date must be after start date.";
    } else {

        // FIX: Ensure user exists (prevents FK error)
        $check_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
        $check_user->bind_param("i", $user_id);
        $check_user->execute();
        $user_result = $check_user->get_result();

        if ($user_result->num_rows === 0) {
            $error_message = "Error: User does not exist in database.";
        } else {

            // Insert new trip
            $stmt = $conn->prepare("
                INSERT INTO trips (user_id, title, description, city, country, start_date, end_date, budget) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "issssssd",
                $user_id,
                $title,
                $description,
                $city,
                $country,
                $start_date,
                $end_date,
                $budget
            );

            if ($stmt->execute()) {
                $trip_id = $stmt->insert_id;

                // Add user as owner in trip_members
                $member_stmt = $conn->prepare("
                    INSERT INTO trip_members (trip_id, user_id, role) 
                    VALUES (?, ?, 'owner')
                ");
                $member_stmt->bind_param("ii", $trip_id, $user_id);
                $member_stmt->execute();

                // Redirect
                header("Location: trip_itinerary.php?trip_id=" . $trip_id);
                exit();

            } else {
                $error_message = "Error creating trip: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Trip -  LOCAL TRIPS</title>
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
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.4s ease;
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
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
        }

        .btn-primary:hover:before {
            opacity: 1;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 15px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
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
                        <a class="nav-link active" href="create_trip.php">Create Trip</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_expenses.php">Expenses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_locations.php">Locations</a>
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
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php" class="active"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="user_expenses.php"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="user_locations.php"><i class="fas fa-map-marked-alt"></i> Discover</a></li>
                        <li><a href="user_itineraries.php"><i class="fas fa-calendar-alt"></i> Itineraries</a></li>
                        <li><a href="user_groups.php"><i class="fas fa-users"></i> Group Trips</a></li>
                        <li><a href="user_profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="dashboard-section">
                    <h2 class="text-white mb-4">Create New Trip</h2>
                    
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Trip Title *</label>
                                    <input type="text" class="form-control" name="title" placeholder="e.g., Summer Vacation in Bali" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Budget (PKR)</label>
                                    <input type="number" class="form-control" name="budget" placeholder="0.00" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Describe your trip..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" class="form-control" name="city" placeholder="e.g., islamabad" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Country *</label>
                                    <input type="text" class="form-control" name="country" placeholder="e.g., pakistan" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Start Date *</label>
                                    <input type="date" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">End Date *</label>
                                    <input type="date" class="form-control" name="end_date" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i>Create Trip
                            </button>
                            <a href="user_dashboard.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="start_date"]').min = today;
        document.querySelector('input[name="end_date"]').min = today;
    </script>
</body>
</html>