<?php
session_start();
require_once 'connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data including profile picture
$user_query = $conn->prepare("SELECT username, email, profile_picture, role FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();

if ($user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
    $username = $user['username'];
    $profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : '';
    $user_role = $user['role'];
} else {
    $username = 'User';
    $profile_picture = '';
    $user_role = 'user';
}

// Get user statistics for dashboard
$total_trips = 0;
$total_expenses = 0;

if (isset($user_id)) {
    // Get total trips
    $trip_query = $conn->prepare("SELECT COUNT(*) as count FROM trips WHERE user_id = ?");
    $trip_query->bind_param("i", $user_id);
    $trip_query->execute();
    $trip_result = $trip_query->get_result();
    $trip_data = $trip_result->fetch_assoc();
    $total_trips = $trip_data['count'] ?? 0;
    
    // Get total expenses
    $expense_query = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ?");
    $expense_query->bind_param("i", $user_id);
    $expense_query->execute();
    $expense_result = $expense_query->get_result();
    $expense_data = $expense_result->fetch_assoc();
    $total_expenses = $expense_data['total'] ?? 0;
}

// Determine current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Navigation</title>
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
        
        /* Sidebar Styles */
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
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            transform: translateX(5px);
        }

        .sidebar-menu a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .user-welcome {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2.2rem;
            color: white;
            font-weight: bold;
            background-size: cover;
            background-position: center;
            border: 3px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.05);
            border-color: var(--sunset-coral);
        }

        .user-info h5 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--white);
        }

        .user-info p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            margin: 0;
        }

        .user-role {
            display: inline-block;
            background: rgba(30, 144, 255, 0.2);
            color: var(--ocean-blue);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 5px;
            border: 1px solid rgba(30, 144, 255, 0.3);
        }

        /* Profile Stats */
        .profile-stats {
            display: flex;
            justify-content: space-around;
            text-align: center;
            margin: 25px 0;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item {
            padding: 5px;
            flex: 1;
        }

        .stat-number {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        /* Section Headers */
        .sidebar-section {
            margin: 25px 0 15px 0;
            padding: 0 15px;
        }

        .sidebar-section h5 {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        /* Badge for notifications */
        .menu-badge {
            background: var(--sunset-coral);
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: auto;
            font-weight: 600;
        }

        /* Quick Actions */
        .quick-actions {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .quick-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .quick-action-btn:hover {
            background: rgba(30, 144, 255, 0.2);
            border-color: var(--ocean-blue);
            transform: translateY(-2px);
            color: var(--white);
            text-decoration: none;
        }

        .quick-action-btn i {
            margin-right: 8px;
            font-size: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .sidebar {
                min-height: auto;
                margin-bottom: 20px;
                position: relative;
                top: 0;
            }
            
            .profile-stats {
                flex-direction: column;
                gap: 10px;
            }
            
            .stat-item {
                padding: 10px 0;
            }
        }

        @media (max-width: 767.98px) {
            .user-avatar {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
            
            .sidebar-menu a {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
        }

        /* Animation for active link */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar-menu li {
            animation: fadeIn 0.3s ease forwards;
            animation-delay: calc(var(--item-index, 0) * 0.1s);
            opacity: 0;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <!-- User Welcome Section -->
        <div class="user-welcome">
            <div class="user-avatar" style="background-image: url('<?php echo htmlspecialchars($profile_picture); ?>'); <?php echo empty($profile_picture) ? 'background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));' : ''; ?>">
                <?php if (empty($profile_picture)): ?>
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h5><?php echo htmlspecialchars($username); ?></h5>
                <span class="user-role"><?php echo htmlspecialchars(ucfirst($user_role)); ?></span>
            </div>
        </div>

        <!-- User Stats -->
        <div class="profile-stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo number_format($total_trips); ?></div>
                <div class="stat-label">Trips</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">$<?php echo number_format($total_expenses, 0); ?></div>
                <div class="stat-label">Expenses</div>
            </div>
        </div>

        <!-- Main Navigation -->
        <div class="sidebar-section">
            <h5>Main Menu</h5>
            <ul class="sidebar-menu">
                <li style="--item-index: 0;">
                    <a href="user_dashboard.php" class="<?php echo ($current_page == 'user_dashboard.php') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li style="--item-index: 1;">
                    <a href="user_trips.php" class="<?php echo ($current_page == 'user_trips.php') ? 'active' : ''; ?>">
                        <i class="fas fa-route"></i>
                        <span>My Trips</span>
                    </a>
                </li>
                <li style="--item-index: 2;">
                    <a href="create_trip.php" class="<?php echo ($current_page == 'create_trip.php') ? 'active' : ''; ?>">
                        <i class="fas fa-plus-circle"></i>
                        <span>Create Trip</span>
                    </a>
                </li>
                <li style="--item-index: 3;">
                    <a href="user_expenses.php" class="<?php echo ($current_page == 'user_expenses.php') ? 'active' : ''; ?>">
                        <i class="fas fa-wallet"></i>
                        <span>Expenses</span>
                        <?php if (isset($_GET['trip_id']) && $total_expenses > 0): ?>
                            <span class="menu-badge">Active</span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Planning Tools -->
        <div class="sidebar-section">
            <h5>Planning Tools</h5>
            <ul class="sidebar-menu">
                <li style="--item-index: 4;">
                    <a href="trip_itinerary.php" class="<?php echo ($current_page == 'trip_itinerary.php') ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Itinerary</span>
                    </a>
                </li>
                <li style="--item-index: 5;">
                    <a href="user_locations.php" class="<?php echo ($current_page == 'user_locations.php') ? 'active' : ''; ?>">
                        <i class="fas fa-map-marked-alt"></i>
                        <span>Discover</span>
                    </a>
                </li>
                <li style="--item-index: 6;">
                    <a href="recommended_trips.php" class="<?php echo ($current_page == 'recommended_trips.php') ? 'active' : ''; ?>">
                        <i class="fas fa-star"></i>
                        <span>Recommendations</span>
                    </a>
                </li>
                <li style="--item-index: 7;">
                    <a href="user_groups.php" class="<?php echo ($current_page == 'user_groups.php') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i>
                        <span>Group Trips</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Account Section -->
        <div class="sidebar-section">
            <h5>Account</h5>
            <ul class="sidebar-menu">
                <li style="--item-index: 8;">
                    <a href="user_profile.php" class="<?php echo ($current_page == 'user_profile.php') ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li style="--item-index: 9;">
                    <a href="user_settings.php" class="<?php echo ($current_page == 'user_settings.php') ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li style="--item-index: 10;">
                    <a href="logout.php" class="">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="create_trip.php" class="quick-action-btn">
                <i class="fas fa-plus"></i> New Trip
            </a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        // Add animation to menu items
        document.addEventListener('DOMContentLoaded', function() {
            const menuItems = document.querySelectorAll('.sidebar-menu li');
            menuItems.forEach((item, index) => {
                item.style.setProperty('--item-index', index);
            });
            
            // Highlight current page
            const currentPage = '<?php echo $current_page; ?>';
            const links = document.querySelectorAll('.sidebar-menu a');
            links.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
            
            // Smooth hover effects
            const menuLinks = document.querySelectorAll('.sidebar-menu a');
            menuLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                link.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'translateX(0)';
                    }
                });
            });
        });
    </script>
</body>
</html>