<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$trip_id = $_GET['trip_id'] ?? 0;

// Verify trip ownership
$trip = $conn->query("SELECT * FROM trips WHERE id = $trip_id AND user_id = $user_id")->fetch_assoc();
if (!$trip) {
    header("Location: user_trips.php");
    exit();
}

// Handle itinerary item addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_itinerary'])) {
    $day_number = $_POST['day_number'];
    $date = $_POST['date'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $estimated_cost = $_POST['estimated_cost'] ?: 0;
    $location_id = $_POST['location_id'] ?: null;
    
    $stmt = $conn->prepare("INSERT INTO trip_itineraries (trip_id, day_number, date, title, description, start_time, end_time, estimated_cost, location_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssssdi", $trip_id, $day_number, $date, $title, $description, $start_time, $end_time, $estimated_cost, $location_id);
    
    if ($stmt->execute()) {
        $success_message = "Activity added successfully!";
    } else {
        $error_message = "Error adding activity. Please try again.";
    }
}

// Handle itinerary item deletion
if (isset($_GET['delete_item'])) {
    $item_id = $_GET['delete_item'];
    $conn->query("DELETE FROM trip_itineraries WHERE id = $item_id AND trip_id = $trip_id");
}

// Get itinerary items
$itinerary_items = $conn->query("
    SELECT ti.*, l.title as location_name, l.latitude, l.longitude 
    FROM trip_itineraries ti 
    LEFT JOIN locations l ON ti.location_id = l.id 
    WHERE ti.trip_id = $trip_id 
    ORDER BY ti.day_number, ti.start_time
")->fetch_all(MYSQLI_ASSOC);

// Get recommended locations
$recommended_locations = $conn->query("
    SELECT * FROM locations 
    WHERE city = '" . $trip['city'] . "' AND status = 'published' 
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Calculate trip duration
$start_date = new DateTime($trip['start_date']);
$end_date = new DateTime($trip['end_date']);
$trip_duration = $start_date->diff($end_date)->days + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itinerary Planner -  LOCAL TRIPS</title>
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

        .form-select,
select {
    color: #000 !important;
}

.form-select option {
    color: #000 !important;
    background-color: #fff !important;
}


        .badge-success {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        /* Itinerary items */
        .itinerary-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .itinerary-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .location-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .location-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Map container */
        #map {
            height: 300px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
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
    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places"></script>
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
                        <a class="nav-link" href="create_trip.php">Create Trip</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user_itineraries.php">Itineraries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_expenses.php">Expenses</a>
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
                        <p class="text-white">Travel Planner</p>
                    </div>
                    
                    <h5 class="text-white mb-4">Trip Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="trip_itinerary.php?trip_id=<?php echo $trip_id; ?>" class="active"><i class="fas fa-calendar-alt"></i> Itinerary</a></li>
                        <li><a href="trip_expenses.php?trip_id=<?php echo $trip_id; ?>"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="trip_locations.php?trip_id=<?php echo $trip_id; ?>"><i class="fas fa-map-marker-alt"></i> Locations</a></li>
                        <li><a href="trip_share.php?trip_id=<?php echo $trip_id; ?>"><i class="fas fa-share-alt"></i> Share Trip</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="dashboard-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="text-white"><?php echo htmlspecialchars($trip['title']); ?></h2>
                            <p class="text-white mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?>
                                • <?php echo date('M j, Y', strtotime($trip['start_date'])); ?> - <?php echo date('M j, Y', strtotime($trip['end_date'])); ?>
                                • <?php echo $trip_duration; ?> days
                            </p>
                        </div>
                       
                    </div>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <!-- Itinerary Planning -->
                    <div class="col-lg-8">
                        <div class="dashboard-section">
                            <h4 class="text-white mb-4">Plan Your Itinerary</h4>
                            
                            <!-- Add Itinerary Item Form -->
                            <div class="mb-4">
                                <form method="POST" action="">
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-2">
                                            <input type="number" class="form-control" name="day_number" placeholder="Day" min="1" max="<?php echo $trip_duration; ?>" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="date" class="form-control" name="date" min="<?php echo $trip['start_date']; ?>" max="<?php echo $trip['end_date']; ?>" required>
                                        </div>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" name="title" placeholder="Activity Title" required>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-2">
                                            <input type="time" class="form-control" name="start_time">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="time" class="form-control" name="end_time">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" class="form-control" name="estimated_cost" placeholder="Estimated Cost" step="0.01" min="0">
                                        </div>
                                        <div class="col-md-5">
                                            <select class="form-control" name="location_id">
                                                <option value="">Select Location (Optional)</option>
                                                <?php foreach ($recommended_locations as $location): ?>
                                                    <option value="<?php echo $location['id']; ?>"><?php echo htmlspecialchars($location['title']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-10">
                                            <textarea class="form-control" name="description" placeholder="Description (Optional)" rows="2"></textarea>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" name="add_itinerary" class="btn btn-primary w-100 h-100">
                                                <i class="fas fa-plus me-1"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Itinerary Display -->
                            <div id="itinerary-container">
                                <?php
                                $current_day = 0;
                                foreach ($itinerary_items as $item):
                                    if ($item['day_number'] != $current_day):
                                        $current_day = $item['day_number'];
                                ?>
                                <div class="mb-3">
                                    <h5 class="text-white border-bottom pb-2">Day <?php echo $current_day; ?> - <?php echo date('D, M j', strtotime($item['date'])); ?></h5>
                                </div>
                                <?php endif; ?>
                                <div class="itinerary-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="text-white mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <?php if ($item['description']): ?>
                                                <p class="text-white mb-1"><?php echo htmlspecialchars($item['description']); ?></p>
                                            <?php endif; ?>
                                            <?php if ($item['location_name']): ?>
                                                <p class="text-primary mb-1">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    <?php echo htmlspecialchars($item['location_name']); ?>
                                                </p>
                                            <?php endif; ?>
                                            <div class="d-flex gap-3">
                                                <?php if ($item['start_time']): ?>
                                                    <small class="text-white">
                                                        <i class="fas fa-clock me-1"></i>
                                                        <?php echo date('g:i A', strtotime($item['start_time'])); ?>
                                                        <?php if ($item['end_time']): ?>
                                                            - <?php echo date('g:i A', strtotime($item['end_time'])); ?>
                                                        <?php endif; ?>
                                                    </small>
                                                <?php endif; ?>
                                                <?php if ($item['estimated_cost'] > 0): ?>
                                                    <small class="text-success">
                                                        <i class="fa-rs me-1"></i>
                                                     RS<?php echo number_format($item['estimated_cost'], 2); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="?trip_id=<?php echo $trip_id; ?>&delete_item=<?php echo $item['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete this activity?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                                <?php if (empty($itinerary_items)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-plus fa-3x text-white mb-3"></i>
                                    <h5 class="text-white">No activities planned yet</h5>
                                    <p class="text-white">Start adding activities to your itinerary!</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recommendations & Map -->
                    <div class="col-lg-4">
                        <!-- Recommended Locations -->
                        <div class="dashboard-section mb-4">
                            <h4 class="text-white mb-3">Recommended Places</h4>
                            <div id="recommended-locations">
                                <?php foreach ($recommended_locations as $location): ?>
                                <div class="location-card" 
                                     onclick="addToItinerary('<?php echo addslashes($location['title']); ?>', '<?php echo addslashes($location['short_description']); ?>', <?php echo $location['id']; ?>)">
                                    <h6 class="text-white mb-1"><?php echo htmlspecialchars($location['title']); ?></h6>
                                    <p class="text-white small mb-1"><?php echo htmlspecialchars($location['short_description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge badge-primary"><?php echo ucfirst($location['category']); ?></span>
                                        <small class="text-white">
                                            <i class="fas fa-star text-warning me-1"></i>
                                            4.5
                                        </small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Trip Map -->
                        <div class="dashboard-section">
                            <h4 class="text-white mb-3">Trip Map</h4>
                            <div id="map"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let map;
        let markers = [];

        
        function initMap() {
            
            const defaultCenter = { lat: -8.4095, lng: 115.1889 };
            
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: defaultCenter,
                styles: [
                    {
                        featureType: 'all',
                        elementType: 'geometry',
                        stylers: [{ color: '#242f3e' }]
                    },
                    {
                        featureType: 'all',
                        elementType: 'labels.text.stroke',
                        stylers: [{ color: '#242f3e' }]
                    }
                ]
            });
            
           
            <?php foreach ($recommended_locations as $location): ?>
                <?php if ($location['latitude'] && $location['longitude']): ?>
                    const marker = new google.maps.Marker({
                        position: { lat: <?php echo $location['latitude']; ?>, lng: <?php echo $location['longitude']; ?> },
                        map: map,
                        title: '<?php echo addslashes($location['title']); ?>',
                        icon: {
                            url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
                        }
                    });
                    
                    const infowindow = new google.maps.InfoWindow({
                        content: `
                            <div>
                                <h6><?php echo addslashes($location['title']); ?></h6>
                                <p class="mb-1"><?php echo addslashes($location['short_description']); ?></p>
                                <small class="text-white"><?php echo ucfirst($location['category']); ?></small>
                            </div>
                        `
                    });
                    
                    marker.addListener('click', () => {
                        infowindow.open(map, marker);
                    });
                    
                    markers.push(marker);
                <?php endif; ?>
            <?php endforeach; ?>
            
           
            <?php foreach ($itinerary_items as $item): ?>
                <?php if ($item['latitude'] && $item['longitude']): ?>
                    const itineraryMarker = new google.maps.Marker({
                        position: { lat: <?php echo $item['latitude']; ?>, lng: <?php echo $item['longitude']; ?> },
                        map: map,
                        title: '<?php echo addslashes($item['title']); ?>',
                        icon: {
                            url: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
                        }
                    });
                    
                    markers.push(itineraryMarker);
                <?php endif; ?>
            <?php endforeach; ?>
        }
        
        // Add recommended location to itinerary form
        function addToItinerary(title, description, locationId) {
            document.querySelector('input[name="title"]').value = title;
            document.querySelector('textarea[name="description"]').value = description;
            document.querySelector('select[name="location_id"]').value = locationId;
            
            // Scroll to form
            document.querySelector('form').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Export itinerary as PDF
        function exportItinerary() {
            alert('Exporting itinerary as PDF...');
            // In a real implementation, this would generate and download a PDF
        }
        
        // Share itinerary
        function shareItinerary() {
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo addslashes($trip['title']); ?> Itinerary',
                    text: 'Check out my travel itinerary for <?php echo addslashes($trip['city']); ?>!',
                    url: window.location.href
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    alert('Trip link copied to clipboard!');
                });
            }
        }
        
        // Initialize map when page loads
        window.onload = initMap;
    </script>
</body>
</html>