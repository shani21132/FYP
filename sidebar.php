<?php
// Check if session is already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$current_page = basename($_SERVER['PHP_SELF']);

// Get user profile picture
$user_query = $conn->prepare("SELECT profile_picture, username FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();
$user = $user_result->fetch_assoc();
$profile_picture = !empty($user['profile_picture']) ? $user['profile_picture'] : '';
?>
<!-- Sidebar CSS -->
<link rel="stylesheet" href="sidebar.css">

<!-- Sidebar -->
<div class="col-lg-3">
    <div class="sidebar">
        <div class="user-welcome">
            <div class="user-avatar"
                style="background-image: url('<?php echo htmlspecialchars($profile_picture); ?>'); <?php echo empty($profile_picture) ? 'background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));' : ''; ?>">
                <?php if (empty($profile_picture)): ?>
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                <?php endif; ?>
            </div>
            <h5 class="text-white">Welcome,
                <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </h5>
            <p class="text-white">Travel Enthusiast</p>
        </div>

        <h5 class="text-white mb-4">User Menu</h5>
        <ul class="sidebar-menu">
            <li>
                <a href="user_dashboard.php" class="<?php echo $current_page == 'user_dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
           
            <li>
                <a href="create_trip.php" class="<?php echo $current_page == 'create_trip.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> Create Trip
                </a>
            </li>
            <li>
                <a href="user_expenses.php" class="<?php echo $current_page == 'user_expenses.php' ? 'active' : ''; ?>">
                    <i class="fas fa-wallet"></i> Expenses
                </a>
            </li>
            
            <li>
                <a href="user_profile.php" class="<?php echo $current_page == 'user_profile.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
           
        </ul>
        
        <!-- Optional: Add logout button in sidebar -->
        <div class="sidebar-logout">
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>