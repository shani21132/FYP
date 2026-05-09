<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$trip_id = $_GET['trip_id'] ?? 0;

// Get user's trips for the dropdown
$user_trips = $conn->query("SELECT * FROM trips WHERE user_id = $user_id ORDER BY start_date DESC")->fetch_all(MYSQLI_ASSOC);

// If a trip is selected, verify ownership and get trip members
if ($trip_id > 0) {
    $trip = $conn->query("SELECT * FROM trips WHERE id = $trip_id AND user_id = $user_id")->fetch_assoc();
    if (!$trip) {
        header("Location: user_expenses.php");
        exit();
    }
    
    // Get trip members (including the trip creator and added members)
    $trip_members = $conn->query("
        SELECT u.id, u.username 
        FROM users u 
        WHERE u.id = $user_id 
        UNION 
        SELECT u.id, u.username 
        FROM trip_members tm 
        JOIN users u ON tm.user_id = u.id 
        WHERE tm.trip_id = $trip_id
    ")->fetch_all(MYSQLI_ASSOC);
    
    // Handle expense addition with group splitting
  // Handle expense addition with group splitting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_expense'])) {
    $date = $_POST['date'] ?? '';
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $currency = $_POST['currency'] ?? 'USD';
    $payment_method = $_POST['payment_method'] ?? '';
    $paid_by = intval($_POST['paid_by'] ?? 0);
    $split_among = $_POST['split_among'] ?? [];
    $group_size = intval($_POST['group_size'] ?? 0);
    
    // Validate required fields
    if (empty($date) || empty($category) || empty($description) || $amount <= 0 || empty($split_among) || $paid_by <= 0) {
        $error_message = "Missing required fields. Please fill all necessary inputs.";
    } else {
        // If group size is specified and valid, create structured split data
        if ($group_size > 0 && $group_size <= count($trip_members)) {
            $per_person = $amount / $group_size;
            $members_data = [];
            
            // Use first X members based on group size
            $selected_members = array_slice(array_column($trip_members, 'id'), 0, $group_size);
            
            foreach ($selected_members as $member_id) {
                $members_data[] = [
                    'member' => $member_id,
                    'amount' => $per_person
                ];
            }
            
            // Create structured split data
            $split_among_data = [
                'group_size' => $group_size,
                'per_person' => $per_person,
                'members' => $members_data
            ];
            
            $split_among_json = json_encode($split_among_data);
        } else {
            // Use existing logic for custom selection
            $split_among_json = json_encode($split_among);
        }

        // Insert expense
        $stmt = $conn->prepare("
            INSERT INTO trip_expenses 
            (trip_id, description, amount, paid_by, split_among, expense_date, category, currency, payment_method) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if ($stmt) {
            $stmt->bind_param(
                "isdisssss", 
                $trip_id, 
                $description, 
                $amount, 
                $paid_by, 
                $split_among_json, 
                $date, 
                $category, 
                $currency, 
                $payment_method
            );

            if ($stmt->execute()) {
                // Recalculate balances
                calculateExpenseBalances($trip_id);

                // Set success message based on group size
                if ($group_size == 2) {
                    $_SESSION['success_message'] = "Expense added successfully! Amount divided equally between 2 persons - $" . number_format($amount/2, 2) . " each.";
                } elseif ($group_size == 4) {
                    $_SESSION['success_message'] = "Expense added successfully! Amount divided equally among 4 persons - $" . number_format($amount/4, 2) . " each.";
                } else {
                    $_SESSION['success_message'] = "Expense added successfully!";
                }

                // Redirect to avoid form resubmission
                header("Location: user_expenses.php?trip_id=" . $trip_id);
                exit();
            } else {
                $error_message = "Error adding expense: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Database error: " . $conn->error;
        }
    }
}

    // Handle expense deletion
    if (isset($_POST['delete_expense'])) {
        $expense_id = intval($_POST['expense_id']);
        
        // Verify expense belongs to user's trip
        $verify_stmt = $conn->prepare("SELECT trip_id FROM trip_expenses WHERE id = ? AND trip_id IN (SELECT id FROM trips WHERE user_id = ?)");
        $verify_stmt->bind_param("ii", $expense_id, $user_id);
        $verify_stmt->execute();
        $verify_result = $verify_stmt->get_result();
        
        if ($verify_result->num_rows > 0) {
            $delete_stmt = $conn->prepare("DELETE FROM trip_expenses WHERE id = ?");
            $delete_stmt->bind_param("i", $expense_id);
            
            if ($delete_stmt->execute()) {
                // Recalculate balances
                calculateExpenseBalances($trip_id);
                $success_message = "Expense deleted successfully!";
            } else {
                $error_message = "Error deleting expense.";
            }
            $delete_stmt->close();
        } else {
            $error_message = "Expense not found or you don't have permission to delete it.";
        }
        $verify_stmt->close();

        header("Location: user_expenses.php?trip_id=" . $trip_id);
        exit();
    }

    // Handle settlement marking
    if (isset($_POST['mark_settled'])) {
        $from_user = intval($_POST['from_user']);
        $to_user = intval($_POST['to_user']);
        $amount = floatval($_POST['amount']);

        // Insert settlement record
        $stmt = $conn->prepare("INSERT INTO expense_settlements (trip_id, from_user, to_user, amount, settled_date) VALUES (?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE settled_date = NOW()");
        
        if ($stmt) {
            $stmt->bind_param("iiid", $trip_id, $from_user, $to_user, $amount);
            if ($stmt->execute()) {
                $success_message = "Payment marked as settled!";
            } else {
                $error_message = "Error marking payment as settled.";
            }
            $stmt->close();
        }
    }

    // Get expenses for the selected trip
    $expenses = $conn->query("
        SELECT te.*, u.username as paid_by_name 
        FROM trip_expenses te 
        JOIN users u ON te.paid_by = u.id 
        WHERE te.trip_id = $trip_id 
        ORDER BY te.expense_date DESC, te.id DESC
    ")->fetch_all(MYSQLI_ASSOC);

    // Calculate statistics
    $total_expenses = $conn->query("SELECT SUM(amount) as total FROM trip_expenses WHERE trip_id = $trip_id")->fetch_assoc()['total'] ?? 0;
    $category_stats = $conn->query("SELECT category, SUM(amount) as total FROM trip_expenses WHERE trip_id = $trip_id GROUP BY category")->fetch_all(MYSQLI_ASSOC);

    $member_balances = calculateMemberBalances($trip_id, $trip_members);
    $settlements = calculateSettlements($member_balances);

    $existing_settlements = $conn->query("
        SELECT es.*, u1.username as from_username, u2.username as to_username 
        FROM expense_settlements es 
        JOIN users u1 ON es.from_user = u1.id 
        JOIN users u2 ON es.to_user = u2.id 
        WHERE es.trip_id = $trip_id
    ")->fetch_all(MYSQLI_ASSOC);
}

// =================== Functions ===================

function calculateMemberBalances($trip_id, $members) {
    global $conn;
    $balances = [];
    foreach ($members as $member) {
        $balances[$member['id']] = ['username'=>$member['username'], 'total_paid'=>0, 'total_share'=>0, 'balance'=>0];
    }
    $paid_expenses = $conn->query("SELECT paid_by, SUM(amount) as total FROM trip_expenses WHERE trip_id = $trip_id GROUP BY paid_by")->fetch_all(MYSQLI_ASSOC);
    foreach ($paid_expenses as $expense) {
        if (isset($balances[$expense['paid_by']])) $balances[$expense['paid_by']]['total_paid'] = $expense['total'];
    }
    $all_expenses = $conn->query("SELECT * FROM trip_expenses WHERE trip_id = $trip_id")->fetch_all(MYSQLI_ASSOC);
    foreach ($all_expenses as $expense) {
        $split_data = json_decode($expense['split_among'], true);
        
        // Handle both old and new split formats
        if (isset($split_data['group_size'])) {
            // New structured format
            foreach ($split_data['members'] as $member_data) {
                $member_id = $member_data['member'];
                $share_amount = $member_data['amount'];
                if (isset($balances[$member_id])) {
                    $balances[$member_id]['total_share'] += $share_amount;
                }
            }
        } else {
            // Old format - array of member IDs
            $split_among = is_array($split_data) ? $split_data : [];
            $split_count = count($split_among);
            if ($split_count > 0) {
                $share_per_person = $expense['amount'] / $split_count;
                foreach ($split_among as $member_id) {
                    if (isset($balances[$member_id])) $balances[$member_id]['total_share'] += $share_per_person;
                }
            }
        }
    }
    foreach ($balances as $member_id => &$balance) {
        $balance['balance'] = $balance['total_paid'] - $balance['total_share'];
    }
    return $balances;
}

function calculateSettlements($balances) {
    $debtors = []; $creditors = [];
    foreach ($balances as $member_id => $balance) {
        if ($balance['balance'] < 0) $debtors[] = ['id'=>$member_id,'username'=>$balance['username'],'amount'=>abs($balance['balance'])];
        elseif ($balance['balance'] > 0) $creditors[] = ['id'=>$member_id,'username'=>$balance['username'],'amount'=>$balance['balance']];
    }
    usort($debtors, fn($a,$b)=>$b['amount']<=>$a['amount']);
    usort($creditors, fn($a,$b)=>$b['amount']<=>$a['amount']);
    $settlements = []; $i=0; $j=0;
    while($i<count($debtors) && $j<count($creditors)){
        $debt=$debtors[$i]['amount']; $credit=$creditors[$j]['amount']; $settle_amount=min($debt,$credit);
        $settlements[]=['from_user'=>$debtors[$i]['id'],'from_username'=>$debtors[$i]['username'],'to_user'=>$creditors[$j]['id'],'to_username'=>$creditors[$j]['username'],'amount'=>$settle_amount];
        $debtors[$i]['amount']-=$settle_amount; $creditors[$j]['amount']-=$settle_amount;
        if($debtors[$i]['amount']==0) $i++; if($creditors[$j]['amount']==0) $j++;
    }
    return $settlements;
}

function calculateExpenseBalances($trip_id) {
    global $conn;
    $conn->query("DELETE FROM expense_settlements WHERE trip_id = $trip_id");
    $trip_members = $conn->query("
        SELECT u.id, u.username 
        FROM users u 
        JOIN trips t ON t.user_id = u.id 
        WHERE t.id = $trip_id 
        UNION 
        SELECT u.id, u.username 
        FROM trip_members tm 
        JOIN users u ON tm.user_id = u.id 
        WHERE tm.trip_id = $trip_id
    ")->fetch_all(MYSQLI_ASSOC);
    $member_balances = calculateMemberBalances($trip_id, $trip_members);
    $settlements = calculateSettlements($member_balances);
    foreach ($settlements as $settlement) {
        $stmt = $conn->prepare("INSERT INTO expense_settlements (trip_id, from_user, to_user, amount) VALUES (?, ?, ?, ?)");
        if($stmt){ $stmt->bind_param("iiid",$trip_id,$settlement['from_user'],$settlement['to_user'],$settlement['amount']); $stmt->execute(); $stmt->close(); }
    }
    return true;
}

// Check for success message from session
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Check for success message from redirect
if (isset($_GET['success']) && $_GET['success']==1){
    $success_message="Expense added successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Expense Tracker -  LOCAL TRIPS</title>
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

        .navbar {
            background: rgba(10, 25, 47, 0.98);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar {
            background: rgba(10, 25, 47, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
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

        .expense-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .expense-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin: 10px 0;
            color: var(--white);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .split-members-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-top: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .balance-positive { color: #28a745; }
        .balance-negative { color: #dc3545; }
        .balance-zero { color: #6c757d; }

        .split-calculation {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .member-balance-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .member-balance-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .settlement-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--sunset-coral);
            transition: all 0.3s ease;
        }

        .settlement-card.settled {
            border-left-color: #28a745;
            opacity: 0.7;
        }

        .settlement-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-route me-2"></i> LOCAL TRIPS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="user_dashboard.php"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="user_trips.php"><i class="fas fa-route me-1"></i>My Trips</a></li>
                    <li class="nav-item"><a class="nav-link" href="create_trip.php"><i class="fas fa-plus-circle me-1"></i>Create Trip</a></li>
                    <li class="nav-item"><a class="nav-link active" href="user_expenses.php"><i class="fas fa-wallet me-1"></i>Expenses</a></li>
                    <li class="nav-item"><a class="nav-link" href="user_locations.php"><i class="fas fa-map-marked-alt me-1"></i>Discover</a></li>
                    <li class="nav-item"><a class="nav-link" href="user_profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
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
                        <p class="text-white">Travel Expense Manager</p>
                    </div>
                    
                    <h5 class="text-white mb-4"><i class="fas fa-bars me-2"></i>Trip Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="user_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="user_trips.php"><i class="fas fa-route"></i> My Trips</a></li>
                        <li><a href="create_trip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>
                        <li><a href="trip_itinerary.php?trip_id=<?php echo $trip_id; ?>"><i class="fas fa-calendar-alt"></i> Itinerary</a></li>
                        <li><a href="user_expenses.php?trip_id=<?php echo $trip_id; ?>" class="active"><i class="fas fa-wallet"></i> Expenses</a></li>
                        <li><a href="user_locations.php"><i class="fas fa-map-marked-alt"></i> Discover</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="dashboard-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="text-white"><i class="fas fa-wallet me-2"></i>Group Expense Tracker</h2>
                            <p class="text-white mb-0">Split expenses among multiple people - Zeeshan, Qadeer, Ubaid, Muhib, Saidzaman, etc.</p>
                        </div>
                        <?php if ($trip_id > 0): ?>
                        <div class="text-end">
                            <h5 class="text-white">Trip: <?php echo htmlspecialchars($trip['title'] ?? ''); ?></h5>
                            <small class="text-white"><?php echo htmlspecialchars($trip['city'] ?? ''); ?>, <?php echo htmlspecialchars($trip['country'] ?? ''); ?></small>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Trip Selection -->
                    <div class="mb-4 p-4" style="background: rgba(255,255,255,0.05); border-radius: 10px;">
                        <h4 class="text-white mb-3"><i class="fas fa-suitcase me-2"></i>Select Trip</h4>
                        <form method="GET" action="" class="row g-2">
                            <div class="col-md-8">
                                <select class="form-select" name="trip_id" onchange="this.form.submit()">
                                    <option value="0">-- Select a Trip --</option>
                                    <?php foreach ($user_trips as $trip_option): ?>
                                        <option value="<?php echo $trip_option['id']; ?>" <?php echo ($trip_id == $trip_option['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($trip_option['title']); ?> - <?php echo htmlspecialchars($trip_option['city']); ?>, <?php echo htmlspecialchars($trip_option['country']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-sync me-2"></i>Load Expenses
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <?php if ($trip_id > 0): ?>
                        <!-- Success/Error Messages -->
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

                        <!-- Expense Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-dollar-sign fa-2x text-success"></i>
                                    <div class="stat-value">$<?php echo number_format($total_expenses, 2); ?></div>
                                    <div class="stat-label">Total Spent</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-receipt fa-2x text-primary"></i>
                                    <div class="stat-value"><?php echo count($expenses); ?></div>
                                    <div class="stat-label">Total Expenses</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-users fa-2x text-warning"></i>
                                    <div class="stat-value"><?php echo count($trip_members); ?></div>
                                    <div class="stat-label">Group Members</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-handshake fa-2x text-info"></i>
                                    <div class="stat-value"><?php echo count($settlements); ?></div>
                                    <div class="stat-label">Pending Settlements</div>
                                </div>
                            </div>
                        </div>

                        <!-- Balance Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="dashboard-section">
                                    <h4 class="text-white mb-3"><i class="fas fa-balance-scale me-2"></i>Member Balances</h4>
                                    <?php foreach ($member_balances as $member_id => $balance): ?>
                                        <div class="member-balance-card">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-white mb-1">
                                                        <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($balance['username']); ?>
                                                    </h6>
                                                    <small class="text-white">
                                                        Paid: $<?php echo number_format($balance['total_paid'], 2); ?> • 
                                                        Share: $<?php echo number_format($balance['total_share'], 2); ?>
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <?php if ($balance['balance'] > 0): ?>
                                                        <span class="balance-positive fw-bold">+$<?php echo number_format($balance['balance'], 2); ?></span>
                                                        <small class="text-success d-block">Gets back</small>
                                                    <?php elseif ($balance['balance'] < 0): ?>
                                                        <span class="balance-negative fw-bold">-$<?php echo number_format(abs($balance['balance']), 2); ?></span>
                                                        <small class="text-danger d-block">Owes</small>
                                                    <?php else: ?>
                                                        <span class="balance-zero fw-bold">$0.00</span>
                                                        <small class="text-white d-block">All settled</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="dashboard-section">
                                    <h4 class="text-white mb-3"><i class="fas fa-exchange-alt me-2"></i>Settlement Summary</h4>
                                    <?php if (!empty($settlements)): ?>
                                        <?php foreach ($settlements as $settlement): 
                                            $is_settled = false;
                                            foreach ($existing_settlements as $existing) {
                                                if ($existing['from_user'] == $settlement['from_user'] && 
                                                    $existing['to_user'] == $settlement['to_user'] && 
                                                    $existing['settled_date'] !== null) {
                                                    $is_settled = true;
                                                    break;
                                                }
                                            }
                                        ?>
                                            <div class="settlement-card <?php echo $is_settled ? 'settled' : ''; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-white mb-1">
                                                            <span class="text-danger"><?php echo htmlspecialchars($settlement['from_username']); ?></span> 
                                                            <i class="fas fa-arrow-right mx-2 text-white"></i>
                                                            <span class="text-success"><?php echo htmlspecialchars($settlement['to_username']); ?></span>
                                                        </h6>
                                                        <small class="text-white">
                                                            <?php echo $is_settled ? '<i class="fas fa-check text-success me-1"></i>Payment completed' : '<i class="fas fa-clock text-warning me-1"></i>Payment required'; ?>
                                                        </small>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="fw-bold text-warning">$<?php echo number_format($settlement['amount'], 2); ?></span>
                                                        <?php if (!$is_settled): ?>
                                                            <div>
                                                                <form method="POST" action="" style="display: inline;">
                                                                    <input type="hidden" name="from_user" value="<?php echo $settlement['from_user']; ?>">
                                                                    <input type="hidden" name="to_user" value="<?php echo $settlement['to_user']; ?>">
                                                                    <input type="hidden" name="amount" value="<?php echo $settlement['amount']; ?>">
                                                                    <button type="submit" name="mark_settled" class="btn btn-sm btn-success mt-1">
                                                                        <i class="fas fa-check me-1"></i>Mark Paid
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-balance-scale fa-3x text-white mb-3"></i>
                                            <p class="text-white">All expenses are settled!</p>
                                            <p class="text-white">No payments required between members.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Add Expense Form -->
                        <div class="mb-4 p-4" style="background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <h4 class="text-white mb-3"><i class="fas fa-plus-circle me-2"></i>Add New Group Expense</h4>
                            <form method="POST" action="" onsubmit="return validateExpenseForm()">
                                <input type="hidden" name="trip_id" value="<?php echo $trip_id; ?>">
                                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label"><i class="fas fa-calendar me-1"></i>Date</label>
                                        <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label"><i class="fas fa-tag me-1"></i>Category</label>
                                        <select class="form-select" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="Accommodation">Accommodation</option>
                                            <option value="Food & Dining">Food & Dining</option>
                                            <option value="Transportation">Transportation</option>
                                            <option value="Activities">Activities</option>
                                            <option value="Shopping">Shopping</option>
                                            <option value="Miscellaneous">Miscellaneous</option>
                                        </select>
                                    </div>
                                   <div class="col-md-3">
    <label class="form-label"><i class="fas fa-money-bill me-1"></i>Amount</label>
    <input type="number" class="form-control" name="amount" step="0.01" min="0" placeholder="0.00" required id="expense-amount" oninput="updateSplitCalculation()" onchange="updateSplitCalculation()">
</div>
                                    <div class="col-md-3">
                                        <label class="form-label"><i class="fas fa-globe me-1"></i>Currency</label>
                                        <select class="form-select" name="currency" required>
                                            <option value="USD">USD</option>
                                            <option value="EUR">EUR</option>
                                            <option value="GBP">GBP</option>
                                            <option value="PKR">PKR</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-pen me-1"></i>Description</label>
                                        <input type="text" class="form-control" name="description" placeholder="What was this expense for?" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label"><i class="fas fa-credit-card me-1"></i>Payment Method</label>
                                        <select class="form-select" name="payment_method" required>
                                            <option value="Cash">Cash</option>
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Debit Card">Debit Card</option>
                                            <option value="Digital Wallet">Digital Wallet</option>
                                        </select>
                                    </div>
                                   <div class="col-md-3">
    <label class="form-label"><i class="fas fa-user-group me-1"></i>Group Size</label>
    <select class="form-select" name="group_size" id="group-size-select" onchange="handleGroupSizeChange()">
        <option value="0">-- Select Group Size --</option>
        <option value="2">2 Persons Group</option>
        <option value="4">4 Persons Group</option>
        <?php for ($i = 1; $i <= min(10, count($trip_members)); $i++): ?>
            <?php if ($i != 2 && $i != 4): ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?> Person<?php echo $i > 1 ? 's' : ''; ?></option>
            <?php endif; ?>
        <?php endfor; ?>
    </select>
</div>
                                    <div class="col-md-3">
                                        <label class="form-label"><i class="fas fa-user me-1"></i>Paid By</label>
                                        <select class="form-select" name="paid_by" required>
                                            <?php foreach ($trip_members as $member): ?>
                                                <option value="<?php echo $member['id']; ?>" <?php echo ($member['id'] == $user_id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($member['username']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Split Among Section -->
                                    <div class="col-12">
                                        <label class="form-label"><i class="fas fa-users me-1"></i>Split Among Group Members</label>
                                        <div class="split-members-container">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select-all-members" onchange="toggleAllMembers(this.checked)" checked>
                                                <label class="form-check-label text-white" for="select-all-members">
                                                    Select All Members (<?php echo count($trip_members); ?> people)
                                                </label>
                                            </div>
                                            <hr class="my-2">
                                            <div class="row">
                                                <?php foreach ($trip_members as $member): ?>
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input member-checkbox" type="checkbox" name="split_among[]" value="<?php echo $member['id']; ?>" id="member-<?php echo $member['id']; ?>" checked onchange="updateSplitCalculation()">
                                                            <label class="form-check-label text-white" for="member-<?php echo $member['id']; ?>">
                                                                <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($member['username']); ?>
                                                            </label>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="split-calculation mt-3">
                                                <small class="text-white"><i class="fas fa-calculator me-1"></i>Split Calculation:</small>
                                                <div id="split-calculation-result" class="text-info mt-1">
                                                    Each person pays: $0.00
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <button type="submit" name="add_expense" class="btn btn-primary w-100 py-3">
                                            <i class="fas fa-plus me-2"></i>Add Expense & Split Among Selected Members
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                       <!-- Expenses List -->
<h4 class="text-white mb-3"><i class="fas fa-history me-2"></i>Expense History</h4>
<div id="expenses-container">
    <?php if (!empty($expenses)): ?>
        <?php foreach ($expenses as $expense): 
            $split_data = json_decode($expense['split_among'], true);
            
            // Handle both old format (array of member IDs) and new format (structured data)
            if (isset($split_data['group_size'])) {
                // New structured format
                $split_count = $split_data['group_size'];
                $share_per_person = $split_data['per_person'];
                $split_member_ids = array_column($split_data['members'], 'member');
                
                // Determine group type for display
                $group_type = '';
                if ($split_count == 2) {
                    $group_type = '2-Persons Group';
                } elseif ($split_count == 4) {
                    $group_type = '4-Persons Group';
                } else {
                    $group_type = $split_count . '-Person Group';
                }
            } else {
                // Old format - array of member IDs
                $split_member_ids = is_array($split_data) ? $split_data : [];
                $split_count = count($split_member_ids);
                $share_per_person = $split_count > 0 ? $expense['amount'] / $split_count : 0;
                $group_type = $split_count . '-Person Group';
            }
            
            // Get member names for display
            $split_members = [];
            foreach ($trip_members as $member) {
                if (in_array($member['id'], $split_member_ids)) {
                    $split_members[] = $member['username'];
                }
            }
        ?>
        <div class="expense-item">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="text-white mb-1">
                        <i class="fas fa-receipt me-2"></i><?php echo htmlspecialchars($expense['description']); ?>
                    </h6>
                    <div class="d-flex flex-wrap gap-3 mb-2">
                        <small class="text-white">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo date('M j, Y', strtotime($expense['expense_date'])); ?>
                        </small>
                        <small class="text-white">
                            <i class="fas fa-tag me-1"></i>
                            <?php echo htmlspecialchars($expense['category']); ?>
                        </small>
                        <small class="text-white">
                            <i class="fas fa-credit-card me-1"></i>
                            <?php echo htmlspecialchars($expense['payment_method']); ?>
                        </small>
                        <small class="text-white">
                            <i class="fas fa-user me-1"></i>
                            Paid by <?php echo htmlspecialchars($expense['paid_by_name']); ?>
                        </small>
                    </div>
             <div class="mb-2">
    <small class="text-white"><i class="fas fa-users me-1"></i>Split among <?php echo $split_count; ?> people:</small>
    <?php if (isset($split_data['group_size'])): ?>
        <?php if ($split_data['group_size'] == 2): ?>
            <span class="badge bg-success ms-2">2-Person Group</span>
        <?php elseif ($split_data['group_size'] == 4): ?>
            <span class="badge bg-info ms-2">4-Person Group</span>
        <?php else: ?>
            <span class="badge bg-primary ms-2"><?php echo $split_data['group_size']; ?>-Person Group</span>
        <?php endif; ?>
    <?php endif; ?>
    <div class="mt-1">
        <?php foreach ($split_members as $member_name): ?>
            <span class="badge bg-secondary me-1 mb-1"><?php echo htmlspecialchars($member_name); ?></span>
        <?php endforeach; ?>
    </div>
</div>
<small class="text-info">
    <i class="fas fa-calculator me-1"></i>
    $<?php echo number_format($share_per_person, 2); ?> per person (Total: $<?php echo number_format($expense['amount'], 2); ?>)
</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-white fw-bold fs-5"><?php echo $expense['currency']; ?> <?php echo number_format($expense['amount'], 2); ?></span>
                    <div class="d-flex gap-1">
                        <form method="POST" action="" style="display: inline;">
                            <input type="hidden" name="expense_id" value="<?php echo $expense['id']; ?>">
                            <button type="submit" name="delete_expense" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this expense?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-receipt fa-3x text-white mb-3"></i>
            <p class="text-white">No expenses recorded yet</p>
            <p class="text-white">Start adding expenses to track your group spending!</p>
        </div>
    <?php endif; ?>
</div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-wallet fa-3x text-white mb-3"></i>
                            <h4 class="text-white">Select a Trip to View Expenses</h4>
                            <p class="text-white">Choose a trip from the dropdown above to start tracking group expenses</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAllMembers(checked) {
            const checkboxes = document.querySelectorAll('.member-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = checked;
            });
            updateSplitCalculation();
        }

  function handleGroupSizeChange() {
    const groupSizeSelect = document.getElementById('group-size-select');
    const groupSize = parseInt(groupSizeSelect.value);
    const memberCheckboxes = document.querySelectorAll('.member-checkbox');
    
    if (groupSize > 0) {
        // Automatically select first X members based on group size
        let count = 0;
        memberCheckboxes.forEach(checkbox => {
            if (count < groupSize) {
                checkbox.checked = true;
                count++;
            } else {
                checkbox.checked = false;
            }
        });
        document.getElementById('select-all-members').checked = false;
        
        // Show specific message for 2 and 4 person groups
        if (groupSize === 2) {
            // Message will be shown after form submission
        } else if (groupSize === 4) {
            // Message will be shown after form submission
        }
    }
    updateSplitCalculation();
}

      function updateSplitCalculation() {
    const amount = parseFloat(document.getElementById('expense-amount').value) || 0;
    const checkedMembers = document.querySelectorAll('.member-checkbox:checked');
    const groupSizeSelect = document.getElementById('group-size-select');
    const groupSize = parseInt(groupSizeSelect.value);
    
    const resultElement = document.getElementById('split-calculation-result');
    
    if (amount > 0) {
        let splitCount, sharePerPerson, message;
        
        if (groupSize > 0) {
            // Use group size for calculation
            splitCount = groupSize;
            sharePerPerson = amount / splitCount;
            
            if (groupSize === 2) {
                message = `2-Person Group: <strong>$${sharePerPerson.toFixed(2)}</strong> per person (Total: $${amount.toFixed(2)})`;
            } else if (groupSize === 4) {
                message = `4-Person Group: <strong>$${sharePerPerson.toFixed(2)}</strong> per person (Total: $${amount.toFixed(2)})`;
            } else {
                message = `${groupSize}-Person Group: <strong>$${sharePerPerson.toFixed(2)}</strong> per person (Total: $${amount.toFixed(2)})`;
            }
        } else {
            // Use checked members for calculation
            splitCount = checkedMembers.length;
            if (splitCount > 0) {
                sharePerPerson = amount / splitCount;
                message = `Custom Selection: <strong>$${sharePerPerson.toFixed(2)}</strong> per person (${splitCount} people, Total: $${amount.toFixed(2)})`;
            } else {
                message = 'Please select group size or members';
            }
        }
        
        resultElement.innerHTML = message;
    } else {
        resultElement.innerHTML = 'Enter amount to see split calculation';
    }
}

        function validateExpenseForm() {
            const amount = parseFloat(document.getElementById('expense-amount').value) || 0;
            const checkedMembers = document.querySelectorAll('.member-checkbox:checked');
            
            if (amount <= 0) {
                alert('Please enter a valid amount greater than 0.');
                return false;
            }
            
            if (checkedMembers.length === 0) {
                alert('Please select at least one person to split the expense with.');
                return false;
            }
            
            return true;
        }

        // Initialize calculation on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateSplitCalculation();
        });
    </script>
</body>
</html>