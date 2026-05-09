<?php
session_start();
require_once 'connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Show admin login form if not logged in
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Hardcoded admin credentials
        $admin_email = 'admin@qjtravels.com';
        $admin_password = 'admin123';
        
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $error_message = "Please fill in all fields.";
        } else {
            // Check admin credentials
            if ($email === $admin_email && $password === $admin_password) {
                // Admin login successful
                $_SESSION['user_id'] = 0;
                $_SESSION['username'] = 'admin';
                $_SESSION['email'] = $admin_email;
                $_SESSION['role'] = 'admin';
                
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error_message = "Invalid admin credentials.";
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - QJ Travels</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            :root {
                --ocean-blue: #1E90FF;
                --sunset-coral: #FF6B6B;
                --light-blue: #90e0ef;
                --white: #ffffff;
                --accent-color: #48cae4;
                --navy-blue: #0a192f;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(-45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue), var(--sunset-coral));
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
                padding: 20px;
                color: var(--white);
            }

            @keyframes gradientBG {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .login-container {
                width: 100%;
                max-width: 400px;
            }

            .login-card {
                background: rgba(10, 25, 47, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 40px 30px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .login-logo {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 10px;
                background: linear-gradient(45deg, var(--white), var(--light-blue));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .login-title {
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 10px;
                color: var(--white);
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                color: var(--white);
                font-weight: 500;
                margin-bottom: 8px;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                color: var(--white);
                padding: 12px 15px;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.15);
                border-color: var(--accent-color);
                color: var(--white);
                box-shadow: 0 0 0 0.25rem rgba(72, 202, 228, 0.25);
            }

            .btn-primary {
                background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 50px;
                font-weight: 600;
                transition: all 0.4s ease;
                box-shadow: 0 4px 20px rgba(30, 144, 255, 0.4);
                width: 100%;
            }

            .btn-primary:hover {
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
            }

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

            .login-footer {
                text-align: center;
                margin-top: 20px;
                color: rgba(255, 255, 255, 0.7);
            }

            .login-footer a {
                color: var(--accent-color);
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .login-footer a:hover {
                color: var(--light-blue);
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="login-logo">QJ TRAVELS</div>
                    <h2 class="login-title">Admin Login</h2>
                    <p class="text-white">System Administrator Access</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email" class="form-label">Admin Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter admin email" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter admin password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Admin Login
                    </button>
                </form>

                <div class="login-footer">
                    <p><a href="login.php">User Login</a> | <a href="index.php">Back to Home</a></p>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit();
}

// Handle PDF Export
if (isset($_GET['export_pdf'])) {
    require_once 'tcpdf/tcpdf.php';
    
    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator('QJ Travels');
    $pdf->SetAuthor('QJ Travels Admin');
    $pdf->SetTitle('Admin Dashboard Report');
    $pdf->SetSubject('Comprehensive System Report');

    // Set default header data
    $pdf->SetHeaderData('', 0, 'QJ TRAVELS ADMIN', 'System Dashboard Report');

    // Set header and footer fonts
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

    // Set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // Set margins
    $pdf->SetMargins(15, 25, 15);
    $pdf->SetHeaderMargin(10);
    $pdf->SetFooterMargin(10);

    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, 15);

    // Set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('helvetica', 'B', 16);

    // Title
    $pdf->Cell(0, 10, 'ADMIN DASHBOARD REPORT', 0, 1, 'C');
    $pdf->Ln(5);

    // Report Date
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->Cell(0, 10, 'Generated on: ' . date('F j, Y \a\t g:i A'), 0, 1, 'C');
    $pdf->Ln(10);

    // System Overview
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'System Overview', 0, 1);
    $pdf->SetFont('helvetica', '', 10);

    $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    $total_trips = $conn->query("SELECT COUNT(*) as count FROM trips")->fetch_assoc()['count'];
    $total_locations = $conn->query("SELECT COUNT(*) as count FROM locations")->fetch_assoc()['count'];
    $active_trips = $conn->query("SELECT COUNT(*) as count FROM trips WHERE end_date >= CURDATE()")->fetch_assoc()['count'];
    $total_employees = $conn->query("SELECT COUNT(*) as count FROM employees")->fetch_assoc()['count'];

    $overview = "Total Users: " . $total_users . "\n" .
                "Total Trips: " . $total_trips . "\n" .
                "Active Trips: " . $active_trips . "\n" .
                "Total Locations: " . $total_locations . "\n" .
                "Total Employees: " . $total_employees . "\n" .
                "Report Period: All Time";

    $pdf->MultiCell(0, 8, $overview, 0, 'L');
    $pdf->Ln(10);

    // User Statistics
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'User Statistics', 0, 1);
    $pdf->SetFont('helvetica', '', 9);

    $users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    
    if (!empty($users)) {
        // Table header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->SetTextColor(0);
        $pdf->SetFont('helvetica', 'B', 9);
        
        $header = array('ID', 'Username', 'Email', 'Role', 'Status', 'Joined');
        $w = array(15, 35, 50, 25, 25, 40);
        
        for($i = 0; $i < count($header); $i++) {
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0);
        $fill = false;
        
        foreach($users as $user) {
            $pdf->Cell($w[0], 6, $user['id'], 'LR', 0, 'C', $fill);
            $pdf->Cell($w[1], 6, substr($user['username'], 0, 15), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[2], 6, substr($user['email'], 0, 25), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[3], 6, ucfirst($user['role']), 'LR', 0, 'C', $fill);
            $pdf->Cell($w[4], 6, ucfirst($user['status']), 'LR', 0, 'C', $fill);
            $pdf->Cell($w[5], 6, date('M j, Y', strtotime($user['created_at'])), 'LR', 0, 'L', $fill);
            $pdf->Ln();
            
            $fill = !$fill;
        }
        
        // Closing line
        $pdf->Cell(array_sum($w), 0, '', 'T');
    } else {
        $pdf->Cell(0, 10, 'No users found', 0, 1);
    }
    $pdf->Ln(10);

    // Employee Statistics
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Employee Statistics', 0, 1);
    $pdf->SetFont('helvetica', '', 9);

    $employees = $conn->query("SELECT * FROM employees ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    
    if (!empty($employees)) {
        // Table header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->SetTextColor(0);
        $pdf->SetFont('helvetica', 'B', 9);
        
        $header = array('ID', 'Name', 'Position', 'Department', 'Salary', 'Status');
        $w = array(15, 40, 35, 30, 25, 25);
        
        for($i = 0; $i < count($header); $i++) {
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0);
        $fill = false;
        
        foreach($employees as $employee) {
            $pdf->Cell($w[0], 6, $employee['id'], 'LR', 0, 'C', $fill);
            $pdf->Cell($w[1], 6, substr($employee['first_name'] . ' ' . $employee['last_name'], 0, 20), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[2], 6, substr($employee['position'], 0, 15), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[3], 6, substr($employee['department'], 0, 12), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[4], 6, '$' . number_format($employee['salary'], 2), 'LR', 0, 'R', $fill);
            $pdf->Cell($w[5], 6, ucfirst($employee['status']), 'LR', 0, 'C', $fill);
            $pdf->Ln();
            
            $fill = !$fill;
        }
        
        // Closing line
        $pdf->Cell(array_sum($w), 0, '', 'T');
    } else {
        $pdf->Cell(0, 10, 'No employees found', 0, 1);
    }
    $pdf->Ln(10);

    // Location Statistics
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Location Statistics', 0, 1);
    $pdf->SetFont('helvetica', '', 9);

    $locations = $conn->query("SELECT * FROM locations ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    
    if (!empty($locations)) {
        // Table header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->SetTextColor(0);
        $pdf->SetFont('helvetica', 'B', 9);
        
        $header = array('ID', 'Title', 'Location', 'Category', 'Status', 'Created');
        $w = array(15, 50, 40, 30, 25, 30);
        
        for($i = 0; $i < count($header); $i++) {
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0);
        $fill = false;
        
        foreach($locations as $location) {
            $pdf->Cell($w[0], 6, $location['id'], 'LR', 0, 'C', $fill);
            $pdf->Cell($w[1], 6, substr($location['title'], 0, 25), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[2], 6, substr($location['city'] . ', ' . $location['country'], 0, 20), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[3], 6, ucfirst($location['category']), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[4], 6, ucfirst($location['status']), 'LR', 0, 'C', $fill);
            $pdf->Cell($w[5], 6, date('M j, Y', strtotime($location['created_at'])), 'LR', 0, 'L', $fill);
            $pdf->Ln();
            
            $fill = !$fill;
        }
        
        // Closing line
        $pdf->Cell(array_sum($w), 0, '', 'T');
    } else {
        $pdf->Cell(0, 10, 'No locations found', 0, 1);
    }
    $pdf->Ln(10);

    // Trip Statistics
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Trip Statistics', 0, 1);
    $pdf->SetFont('helvetica', '', 9);

    $trips = $conn->query("
        SELECT t.*, u.username 
        FROM trips t 
        JOIN users u ON t.user_id = u.id 
        ORDER BY t.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    if (!empty($trips)) {
        // Table header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->SetTextColor(0);
        $pdf->SetFont('helvetica', 'B', 9);
        
        $header = array('ID', 'Title', 'User', 'Destination', 'Dates', 'Status');
        $w = array(15, 45, 25, 35, 40, 20);
        
        for($i = 0; $i < count($header); $i++) {
            $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0);
        $fill = false;
        
        foreach($trips as $trip) {
            $dates = date('M j', strtotime($trip['start_date'])) . " - " . date('M j, Y', strtotime($trip['end_date']));
            
            $pdf->Cell($w[0], 6, $trip['id'], 'LR', 0, 'C', $fill);
            $pdf->Cell($w[1], 6, substr($trip['title'], 0, 20), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[2], 6, substr($trip['username'], 0, 12), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[3], 6, substr($trip['city'] . ', ' . $trip['country'], 0, 18), 'LR', 0, 'L', $fill);
            $pdf->Cell($w[4], 6, $dates, 'LR', 0, 'L', $fill);
            $pdf->Cell($w[5], 6, ucfirst($trip['status']), 'LR', 0, 'C', $fill);
            $pdf->Ln();
            
            $fill = !$fill;
        }
        
        // Closing line
        $pdf->Cell(array_sum($w), 0, '', 'T');
    } else {
        $pdf->Cell(0, 10, 'No trips found', 0, 1);
    }
    $pdf->Ln(10);

    // Summary Statistics
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Summary Statistics', 0, 1);
    $pdf->SetFont('helvetica', '', 10);

    // Additional stats
    $active_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'")->fetch_assoc()['count'];
    $inactive_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'inactive'")->fetch_assoc()['count'];
    $published_locations = $conn->query("SELECT COUNT(*) as count FROM locations WHERE status = 'published'")->fetch_assoc()['count'];
    $draft_locations = $conn->query("SELECT COUNT(*) as count FROM locations WHERE status = 'draft'")->fetch_assoc()['count'];
    $active_employees = $conn->query("SELECT COUNT(*) as count FROM employees WHERE status = 'active'")->fetch_assoc()['count'];
    $inactive_employees = $conn->query("SELECT COUNT(*) as count FROM employees WHERE status = 'inactive'")->fetch_assoc()['count'];

    $summary = "Active Users: " . $active_users . " (" . round(($active_users/$total_users)*100, 1) . "%)\n" .
               "Inactive Users: " . $inactive_users . " (" . round(($inactive_users/$total_users)*100, 1) . "%)\n" .
               "Published Locations: " . $published_locations . " (" . round(($published_locations/$total_locations)*100, 1) . "%)\n" .
               "Draft Locations: " . $draft_locations . " (" . round(($draft_locations/$total_locations)*100, 1) . "%)\n" .
               "Active Employees: " . $active_employees . " (" . round(($active_employees/$total_employees)*100, 1) . "%)\n" .
               "Inactive Employees: " . $inactive_employees . " (" . round(($inactive_employees/$total_employees)*100, 1) . "%)\n\n" .
               "System Uptime: 100%\n" .
               "Last Data Update: " . date('F j, Y \a\t g:i A');

    $pdf->MultiCell(0, 8, $summary, 0, 'L');

    // Add footer note
    $pdf->SetY(-30);
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->Cell(0, 10, 'This is an automated admin report generated by QJ Travels System. Confidential - For internal use only.', 0, 0, 'C');

    // Close and output PDF document
    $pdf->Output('admin_dashboard_report_' . date('Y-m-d') . '.pdf', 'D');
    exit();
}

// Handle file upload
function uploadImage($file, $target_dir = "uploads/") {
    if ($file["error"] !== 0) {
        return false; // No file uploaded
    }

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Check if tmp file exists
    if (!file_exists($file["tmp_name"])) {
        return false;
    }

    // Check if image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return false;
    }

    // Check file size (5MB)
    if ($file["size"] > 5000000) {
        return false;
    }

    $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
        return false;
    }

    // New filename
    $new_filename = uniqid() . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file;
    }

    return false;
}

// Handle user management actions
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'delete_user':
            $user_id = $_GET['user_id'];
            $conn->query("DELETE FROM users WHERE id = $user_id");
            break;
        case 'toggle_user_status':
            $user_id = $_GET['user_id'];
            $current_status = $conn->query("SELECT status FROM users WHERE id = $user_id")->fetch_assoc()['status'];
            $new_status = $current_status === 'active' ? 'inactive' : 'active';
            $conn->query("UPDATE users SET status = '$new_status' WHERE id = $user_id");
            break;
        case 'delete_trip':
            $trip_id = $_GET['trip_id'];
            $conn->query("DELETE FROM trips WHERE id = $trip_id");
            break;
        case 'toggle_location_status':
            $location_id = $_GET['location_id'];
            $current_status = $conn->query("SELECT status FROM locations WHERE id = $location_id")->fetch_assoc()['status'];
            $new_status = $current_status === 'published' ? 'draft' : 'published';
            $conn->query("UPDATE locations SET status = '$new_status' WHERE id = $location_id");
            break;
        case 'delete_location':
            $location_id = $_GET['location_id'];
            // Delete associated image file
            $location = $conn->query("SELECT image_url FROM locations WHERE id = $location_id")->fetch_assoc();
            if ($location['image_url'] && file_exists($location['image_url'])) {
                unlink($location['image_url']);
            }
            $conn->query("DELETE FROM locations WHERE id = $location_id");
            break;
        case 'toggle_employee_status':
            $employee_id = $_GET['employee_id'];
            $current_status = $conn->query("SELECT status FROM employees WHERE id = $employee_id")->fetch_assoc()['status'];
            $new_status = $current_status === 'active' ? 'inactive' : 'active';
            $conn->query("UPDATE employees SET status = '$new_status' WHERE id = $employee_id");
            break;
        case 'delete_employee':
            $employee_id = $_GET['employee_id'];
            $conn->query("DELETE FROM employees WHERE id = $employee_id");
            break;
    }
    header("Location: admin_dashboard.php");
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_location'])) {
        $title = trim($_POST['title']);
        $city = trim($_POST['city']);
        $country = trim($_POST['country']);
        $category = $_POST['category'];
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $latitude = $_POST['latitude'] ?: null;
        $longitude = $_POST['longitude'] ?: null;
        $status = $_POST['status'];
        $price_range = $_POST['price_range'];
        
        $image_url = null;
        if (isset($_FILES['location_image']) && $_FILES['location_image']['error'] === 0) {
            $image_url = uploadImage($_FILES['location_image']);
        }
        
        $stmt = $conn->prepare("INSERT INTO locations (title, city, country, category, short_description, description, latitude, longitude, status, image_url, price_range) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssddsss", $title, $city, $country, $category, $short_description, $description, $latitude, $longitude, $status, $image_url, $price_range);
        $stmt->execute();
        $stmt->close();
    }
    
    if (isset($_POST['update_location'])) {
        $location_id = $_POST['location_id'];
        $title = trim($_POST['title']);
        $city = trim($_POST['city']);
        $country = trim($_POST['country']);
        $category = $_POST['category'];
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $latitude = $_POST['latitude'] ?: null;
        $longitude = $_POST['longitude'] ?: null;
        $status = $_POST['status'];
        $price_range = $_POST['price_range'];
        
        $image_url = isset($_POST['current_image']) ? $_POST['current_image'] : null;

        // Handle new image upload
        if (isset($_FILES['location_image']) && $_FILES['location_image']['error'] === 0) {
            // Delete old image
            if (!empty($image_url) && file_exists($image_url)) {
                unlink($image_url);
            }

            $uploaded = uploadImage($_FILES['location_image']);

            if ($uploaded !== false) {
                $image_url = $uploaded;
            }
        }
        
        $stmt = $conn->prepare("UPDATE locations SET title = ?, city = ?, country = ?, category = ?, short_description = ?, description = ?, latitude = ?, longitude = ?, status = ?, price_range = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("ssssssddsssi", $title, $city, $country, $category, $short_description, $description, $latitude, $longitude, $status, $price_range, $image_url, $location_id);
        $stmt->execute();
    }
    
    if (isset($_POST['add_employee'])) {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $position = $_POST['position'];
        $department = $_POST['department'];
        $salary = $_POST['salary'];
        $hire_date = $_POST['hire_date'];
        $status = $_POST['status'];
        $address = trim($_POST['address']);

        $stmt = $conn->prepare("INSERT INTO employees (first_name, last_name, email, phone, position, department, salary, hire_date, status, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssdsss", $first_name, $last_name, $email, $phone, $position, $department, $salary, $hire_date, $status, $address);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['update_employee'])) {
        $employee_id = $_POST['employee_id'];
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $position = $_POST['position'];
        $department = $_POST['department'];
        $salary = $_POST['salary'];
        $hire_date = $_POST['hire_date'];
        $status = $_POST['status'];
        $address = trim($_POST['address']);

        $stmt = $conn->prepare("UPDATE employees SET first_name = ?, last_name = ?, email = ?, phone = ?, position = ?, department = ?, salary = ?, hire_date = ?, status = ?, address = ? WHERE id = ?");
        $stmt->bind_param("ssssssdsssi", $first_name, $last_name, $email, $phone, $position, $department, $salary, $hire_date, $status, $address, $employee_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin_dashboard.php");
    exit();
}

// Get analytics data
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_trips = $conn->query("SELECT COUNT(*) as count FROM trips")->fetch_assoc()['count'];
$total_locations = $conn->query("SELECT COUNT(*) as count FROM locations")->fetch_assoc()['count'];
$active_trips = $conn->query("SELECT COUNT(*) as count FROM trips WHERE end_date >= CURDATE()")->fetch_assoc()['count'];

// Most visited cities
$popular_cities = $conn->query("
    SELECT city, country, COUNT(*) as trip_count 
    FROM trips 
    GROUP BY city, country 
    ORDER BY trip_count DESC 
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// User engagement (trips per user)
$user_engagement = $conn->query("
    SELECT 
        COUNT(*) as total_trips,
        COUNT(DISTINCT user_id) as total_users,
        ROUND(COUNT(*) / COUNT(DISTINCT user_id), 2) as trips_per_user
    FROM trips
")->fetch_assoc();

// Recent activity
$recent_trips = $conn->query("
    SELECT t.*, u.username 
    FROM trips t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.created_at DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get all trips
$trips = $conn->query("
    SELECT t.*, u.username 
    FROM trips t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get all locations
$locations = $conn->query("SELECT * FROM locations ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Monthly user registrations for chart
$monthly_registrations = $conn->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as count
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month
")->fetch_all(MYSQLI_ASSOC);

// Monthly trip creations for chart
$monthly_trips = $conn->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as count
    FROM trips 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - QJ Travels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .form-select,
select {
    color: #000 !important;
}

.form-select option {
    color: #000 !important;
    background-color: #fff !important;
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
        }

        /* Employee avatar */
        .employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 0.8rem;
        }

        /* Location image */
        .location-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.1);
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

        .btn-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            background: rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }

        .btn-warning {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .btn-warning:hover {
            background: rgba(255, 193, 7, 0.3);
            color: #ffc107;
        }

        .btn-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .btn-success:hover {
            background: rgba(40, 167, 69, 0.3);
            color: #28a745;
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

        .badge-danger {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        /* Stats cards */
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

        /* Chart containers */
        .chart-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 300px;
        }

        /* Table styles */
        .table-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-height: 400px;
            overflow-y: auto;
        }

        .admin-table {
            width: 100%;
            color: var(--white);
        }

        .admin-table th {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            font-weight: 600;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .admin-table td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Modal styles */
        .modal-content {
            background: rgba(10, 25, 47, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--white);
        }

        .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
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
            <a class="navbar-brand" href="#">QJ TRAVELS ADMIN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_dashboard.php">User View</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">View Website</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php?export_pdf=1">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </a>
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
                            <i class="fas fa-crown"></i>
                        </div>
                        <h5 class="text-white">Admin Panel</h5>
                        <p class="text-white">System Administrator</p>
                    </div>
                    
                    <h5 class="text-white mb-4">Admin Menu</h5>
                    <ul class="sidebar-menu">
                        <li><a href="#analytics" class="active"><i class="fas fa-chart-bar"></i> Analytics</a></li>
                        <li><a href="#users"><i class="fas fa-users"></i> User Management</a></li>
                        <li><a href="#employees"><i class="fas fa-user-tie"></i> Employee Management</a></li>
                        <li><a href="#trips"><i class="fas fa-route"></i> Trip Management</a></li>
                        <li><a href="#locations"><i class="fas fa-map-marker-alt"></i> Location Management</a></li>
                        <li><a href="#reports"><i class="fas fa-file-alt"></i> Reports</a></li>
                        <li><a href="user_settings.php"><i class="fas fa-cog"></i> System Settings</a></li>
                    </ul>
                    
                    <!-- Quick Report Actions -->
                    <div class="mt-4 p-3 bg-dark rounded">
                        <h6 class="text-white mb-3">Quick Reports</h6>
                        <a href="admin_dashboard.php?export_pdf=1" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-file-pdf me-2"></i>Export Full Report
                        </a>
                        <button class="btn btn-success btn-sm w-100 mb-2" onclick="exportUserReport()">
                            <i class="fas fa-users me-2"></i>User Statistics
                        </button>
                        <button class="btn btn-warning btn-sm w-100 mb-2" onclick="exportTripReport()">
                            <i class="fas fa-route me-2"></i>Trip Statistics
                        </button>
                        <button class="btn btn-info btn-sm w-100" onclick="exportLocationReport()">
                            <i class="fas fa-map-marker-alt me-2"></i>Location Statistics
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Analytics Dashboard -->
                <div class="dashboard-section" id="analytics">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-white">Analytics Dashboard</h2>
                        <div class="d-flex gap-2">
                            <a href="admin_dashboard.php?export_pdf=1" class="btn btn-primary">
                                <i class="fas fa-file-pdf me-2"></i>Export Full Report
                            </a>
                            <button class="btn btn-primary" onclick="refreshAnalytics()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                    
                    <!-- Key Metrics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-users fa-2x text-primary"></i>
                                <div class="stat-value"><?php echo $total_users; ?></div>
                                <div class="stat-label">Total Users</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-route fa-2x text-success"></i>
                                <div class="stat-value"><?php echo $total_trips; ?></div>
                                <div class="stat-label">Total Trips</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-map-marker-alt fa-2x text-warning"></i>
                                <div class="stat-value"><?php echo $total_locations; ?></div>
                                <div class="stat-label">Locations</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-calendar-check fa-2x text-info"></i>
                                <div class="stat-value"><?php echo $active_trips; ?></div>
                                <div class="stat-label">Active Trips</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Charts -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="chart-container">
                                <h5 class="text-white mb-3">User Registrations</h5>
                                <canvas id="usersChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-container">
                                <h5 class="text-white mb-3">Trip Creation</h5>
                                <canvas id="tripsChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Popular Cities & Engagement -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="table-container">
                                <h5 class="text-white mb-3">Most Visited Cities</h5>
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>City</th>
                                            <th>Country</th>
                                            <th>Trips</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($popular_cities as $city): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($city['city']); ?></td>
                                            <td><?php echo htmlspecialchars($city['country']); ?></td>
                                            <td><span class="badge badge-primary"><?php echo $city['trip_count']; ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="table-container">
                                <h5 class="text-white mb-3">User Engagement</h5>
                                <div class="p-3">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="stat-value"><?php echo $user_engagement['trips_per_user']; ?></div>
                                            <div class="stat-label">Trips per User</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stat-value"><?php echo $user_engagement['total_trips']; ?></div>
                                            <div class="stat-label">Total Trips</div>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h6 class="text-white">Recent Activity</h6>
                                        <?php foreach ($recent_trips as $trip): ?>
                                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary">
                                            <div>
                                                <small class="text-white"><?php echo htmlspecialchars($trip['username']); ?></small>
                                                <br>
                                                <small class="text-white"><?php echo htmlspecialchars($trip['title']); ?></small>
                                            </div>
                                            <small class="text-white"><?php echo date('M j', strtotime($trip['created_at'])); ?></small>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports Section -->
                <div class="dashboard-section" id="reports">
                    <h2 class="text-white mb-4">Reports & Analytics</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h4 class="text-white">Full System Report</h4>
                                <p class="text-white">Complete PDF report with all system data</p>
                                <a href="admin_dashboard.php?export_pdf=1" class="btn btn-danger btn-sm">
                                    <i class="fas fa-download me-2"></i>Download PDF
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <i class="fas fa-chart-pie fa-3x text-primary mb-3"></i>
                                <h4 class="text-white">Custom Reports</h4>
                                <p class="text-white">Generate specific reports by date range</p>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#customReportModal">
                                    <i class="fas fa-cog me-2"></i>Generate
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <i class="fas fa-database fa-3x text-success mb-3"></i>
                                <h4 class="text-white">Data Export</h4>
                                <p class="text-white">Export data in CSV format for analysis</p>
                                <button class="btn btn-success btn-sm" onclick="exportCSV()">
                                    <i class="fas fa-file-csv me-2"></i>Export CSV
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Management -->
                <div class="dashboard-section" id="users">
                    <h2 class="text-white mb-4">User Management</h2>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-warning' : 'badge-primary'; ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $user['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="admin_dashboard.php?action=toggle_user_status&user_id=<?php echo $user['id']; ?>" 
                                               class="btn btn-<?php echo $user['status'] === 'active' ? 'warning' : 'success'; ?>">
                                                <i class="fas fa-<?php echo $user['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                                            </a>
                                            <a href="admin_dashboard.php?action=delete_user&user_id=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Employee Management -->
                <div class="dashboard-section" id="employees">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-white">Employee Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                            <i class="fas fa-user-plus me-2"></i>Add Employee
                        </button>
                    </div>
                    
                    <!-- Employee Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-users fa-2x text-primary"></i>
                                <div class="stat-value">
                                    <?php 
                                    $total_employees = $conn->query("SELECT COUNT(*) as count FROM employees")->fetch_assoc()['count'];
                                    echo $total_employees; 
                                    ?>
                                </div>
                                <div class="stat-label">Total Employees</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-user-check fa-2x text-success"></i>
                                <div class="stat-value">
                                    <?php 
                                    $active_employees = $conn->query("SELECT COUNT(*) as count FROM employees WHERE status = 'active'")->fetch_assoc()['count'];
                                    echo $active_employees; 
                                    ?>
                                </div>
                                <div class="stat-label">Active Employees</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-user-tie fa-2x text-warning"></i>
                                <div class="stat-value">
                                    <?php 
                                    $managers = $conn->query("SELECT COUNT(*) as count FROM employees WHERE position = 'manager'")->fetch_assoc()['count'];
                                    echo $managers; 
                                    ?>
                                </div>
                                <div class="stat-label">Managers</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fas fa-calendar-alt fa-2x text-info"></i>
                                <div class="stat-value">
                                    <?php 
                                    $new_this_month = $conn->query("SELECT COUNT(*) as count FROM employees WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())")->fetch_assoc()['count'];
                                    echo $new_this_month; 
                                    ?>
                                </div>
                                <div class="stat-label">New This Month</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Position</th>
                                    <th>Department</th>
                                    <th>Salary</th>
                                    <th>Status</th>
                                    <th>Hire Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $employees = $conn->query("SELECT * FROM employees ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
                                foreach ($employees as $employee): 
                                ?>
                                <tr>
                                    <td><?php echo $employee['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="employee-avatar me-2">
                                                <?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="text-white"><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></div>
                                                <small class="text-white">ID: EMP<?php echo str_pad($employee['id'], 4, '0', STR_PAD_LEFT); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['phone'] ?: 'N/A'); ?></td>
                                    <td>
                                        <span class="badge badge-primary"><?php echo ucfirst($employee['position']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-warning"><?php echo ucfirst($employee['department']); ?></span>
                                    </td>
                                    <td>$<?php echo number_format($employee['salary'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo $employee['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo ucfirst($employee['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($employee['hire_date'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-primary" onclick="editEmployee(<?php echo $employee['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="admin_dashboard.php?action=toggle_employee_status&employee_id=<?php echo $employee['id']; ?>" 
                                               class="btn btn-<?php echo $employee['status'] === 'active' ? 'warning' : 'success'; ?>">
                                                <i class="fas fa-<?php echo $employee['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                                            </a>
                                            <a href="admin_dashboard.php?action=delete_employee&employee_id=<?php echo $employee['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this employee?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Trip Management -->
                <div class="dashboard-section" id="trips">
                    <h2 class="text-white mb-4">Trip Management</h2>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>User</th>
                                    <th>Destination</th>
                                    <th>Dates</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($trips as $trip): ?>
                                <tr>
                                    <td><?php echo $trip['id']; ?></td>
                                    <td><?php echo htmlspecialchars($trip['title']); ?></td>
                                    <td><?php echo htmlspecialchars($trip['username']); ?></td>
                                    <td><?php echo htmlspecialchars($trip['city']); ?>, <?php echo htmlspecialchars($trip['country']); ?></td>
                                    <td>
                                        <small><?php echo date('M j', strtotime($trip['start_date'])); ?> - <?php echo date('M j, Y', strtotime($trip['end_date'])); ?></small>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($trip['created_at'])); ?></td>
                                    <td>
                                        <a href="admin_dashboard.php?action=delete_trip&trip_id=<?php echo $trip['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Are you sure you want to delete this trip?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Location Management -->
                <div class="dashboard-section" id="locations">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-white">Location Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLocationModal">
                            <i class="fas fa-plus me-2"></i>Add Location
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Location</th>
                                    <th>Category</th>
                                    <th>Price Range</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locations as $location): ?>
                                <tr>
                                    <td>
                                        <?php if ($location['image_url']): ?>
                                            <img src="<?php echo htmlspecialchars($location['image_url']); ?>" alt="<?php echo htmlspecialchars($location['title']); ?>" class="location-image">
                                        <?php else: ?>
                                            <div class="location-image bg-secondary d-flex align-items-center justify-content-center">
                                                <i class="fas fa-image text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($location['title']); ?></td>
                                    <td><?php echo htmlspecialchars($location['city']); ?>, <?php echo htmlspecialchars($location['country']); ?></td>
                                    <td>
                                        <span class="badge badge-primary"><?php echo ucfirst($location['category']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success"><?php echo htmlspecialchars($location['price_range']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $location['status'] === 'published' ? 'badge-success' : 'badge-warning'; ?>">
                                            <?php echo ucfirst($location['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($location['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-primary" onclick="editLocation(<?php echo $location['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="admin_dashboard.php?action=toggle_location_status&location_id=<?php echo $location['id']; ?>" 
                                               class="btn btn-<?php echo $location['status'] === 'published' ? 'warning' : 'success'; ?>">
                                                <i class="fas fa-<?php echo $location['status'] === 'published' ? 'eye-slash' : 'eye'; ?>"></i>
                                            </a>
                                            <a href="admin_dashboard.php?action=delete_location&location_id=<?php echo $location['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this location?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Report Modal -->
    <div class="modal fade" id="customReportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate Custom Report</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="customReportForm" method="GET" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Report Type</label>
                            <select class="form-select" name="report_type" required>
                                <option value="user_summary">User Summary</option>
                                <option value="trip_summary">Trip Summary</option>
                                <option value="location_summary">Location Summary</option>
                                <option value="employee_summary">Employee Summary</option>
                                <option value="financial_summary">Financial Summary</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Format</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="pdf" checked>
                                <label class="form-check-label">PDF</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="csv">
                                <label class="form-check-label">CSV</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Location Modal -->
    <div class="modal fade" id="addLocationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Location</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    <option value="attraction">Attraction</option>
                                    <option value="restaurant">Restaurant</option>
                                    <option value="hotel">Hotel</option>
                                    <option value="landmark">Landmark</option>
                                    <option value="nature">Nature</option>
                                    <option value="shopping">Shopping</option>
                                    <option value="beach">Beach</option>
                                    <option value="mountain">Mountain</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" name="country" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Short Description</label>
                                <input type="text" class="form-control" name="short_description" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Latitude</label>
                                <input type="number" step="any" class="form-control" name="latitude">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Longitude</label>
                                <input type="number" step="any" class="form-control" name="longitude">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Price Range</label>
                                <select class="form-select" name="price_range" required>
                                    <option value="PKR">Budget (PKR)</option>
                                    <option value="PKR">Moderate (PKR)</option>
                                    <option value="PKR">Expensive (PKR)</option>
                                    <option value="PKR">Luxury (PKR)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Location Image</label>
                                <input type="file" class="form-control" name="location_image" accept="image/*">
                                <small class="text-white">Recommended size: 800x600px. Max file size: 5MB</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_location" class="btn btn-primary">Add Location</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Location Modal -->
    <div class="modal fade" id="editLocationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Location</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="modal-body" id="editLocationForm">
                        <!-- Form will be populated by JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_location" class="btn btn-primary">Update Location</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Employee Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Position</label>
                                <select class="form-select" name="position" required>
                                    <option value="manager">Manager</option>
                                    <option value="developer">Developer</option>
                                    <option value="designer">Designer</option>
                                    <option value="sales">Sales Executive</option>
                                    <option value="support">Support Staff</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <select class="form-select" name="department" required>
                                    <option value="technology">Technology</option>
                                    <option value="sales">Sales</option>
                                    <option value="marketing">Marketing</option>
                                    <option value="operations">Operations</option>
                                    <option value="support">Customer Support</option>
                                    <option value="hr">Human Resources</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salary ($)</label>
                                <input type="number" step="0.01" class="form-control" name="salary" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hire Date</label>
                                <input type="date" class="form-control" name="hire_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_employee" class="btn btn-primary">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Employee</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body" id="editEmployeeForm">
                        <!-- Form will be populated by JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_employee" class="btn btn-primary">Update Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Users Chart
            const usersCtx = document.getElementById('usersChart').getContext('2d');
            const usersChart = new Chart(usersCtx, {
                type: 'line',
                data: {
                    labels: [
                        <?php 
                        foreach($monthly_registrations as $data) {
                            echo "'" . $data['month'] . "',";
                        }
                        ?>
                    ],
                    datasets: [{
                        label: 'User Registrations',
                        data: [
                            <?php 
                            foreach($monthly_registrations as $data) {
                                echo $data['count'] . ",";
                            }
                            ?>
                        ],
                        borderColor: '#1E90FF',
                        backgroundColor: 'rgba(30, 144, 255, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white',
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        y: {
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        }
                    }
                }
            });
            
            // Trips Chart
            const tripsCtx = document.getElementById('tripsChart').getContext('2d');
            const tripsChart = new Chart(tripsCtx, {
                type: 'bar',
                data: {
                    labels: [
                        <?php 
                        foreach($monthly_trips as $data) {
                            echo "'" . $data['month'] . "',";
                        }
                        ?>
                    ],
                    datasets: [{
                        label: 'Trips Created',
                        data: [
                            <?php 
                            foreach($monthly_trips as $data) {
                                echo $data['count'] . ",";
                            }
                            ?>
                        ],
                        backgroundColor: 'rgba(255, 107, 107, 0.8)',
                        borderColor: '#FF6B6B',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white',
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        y: {
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        }
                    }
                }
            });
        });
        
        function refreshAnalytics() {
            location.reload();
        }
        
        // Export functions
        function exportUserReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=users';
        }
        
        function exportTripReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=trips';
        }
        
        function exportLocationReport() {
            window.location.href = 'admin_dashboard.php?export_pdf=1&report_type=locations';
        }
        
        function exportCSV() {
            alert('CSV export would be implemented here. This would generate a CSV file with all system data.');
            // In a real implementation, this would redirect to a CSV export script
            // window.location.href = 'export_csv.php';
        }
        
        // Edit Location Function
        async function editLocation(locationId) {
            try {
                const response = await fetch(`get_location.php?id=${locationId}`);
                const location = await response.json();
                
                const formHtml = `
                    <input type="hidden" name="location_id" value="${location.id}">
                    <input type="hidden" name="current_image" value="${location.image_url || ''}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="${location.title}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" required>
                                <option value="attraction" ${location.category === 'attraction' ? 'selected' : ''}>Attraction</option>
                                <option value="restaurant" ${location.category === 'restaurant' ? 'selected' : ''}>Restaurant</option>
                                <option value="hotel" ${location.category === 'hotel' ? 'selected' : ''}>Hotel</option>
                                <option value="landmark" ${location.category === 'landmark' ? 'selected' : ''}>Landmark</option>
                                <option value="nature" ${location.category === 'nature' ? 'selected' : ''}>Nature</option>
                                <option value="shopping" ${location.category === 'shopping' ? 'selected' : ''}>Shopping</option>
                                <option value="beach" ${location.category === 'beach' ? 'selected' : ''}>Beach</option>
                                <option value="mountain" ${location.category === 'mountain' ? 'selected' : ''}>Mountain</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="${location.city}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" name="country" value="${location.country}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Short Description</label>
                            <input type="text" class="form-control" name="short_description" value="${location.short_description}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required>${location.description}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" name="latitude" value="${location.latitude || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" name="longitude" value="${location.longitude || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price Range</label>
                            <select class="form-select" name="price_range" required>
                                <option value="$" ${location.price_range === '$' ? 'selected' : ''}>Budget ($)</option>
                                <option value="$$" ${location.price_range === '$$' ? 'selected' : ''}>Moderate ($$)</option>
                                <option value="$$$" ${location.price_range === '$$$' ? 'selected' : ''}>Expensive ($$$)</option>
                                <option value="$$$$" ${location.price_range === '$$$$' ? 'selected' : ''}>Luxury ($$$$)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="published" ${location.status === 'published' ? 'selected' : ''}>Published</option>
                                <option value="draft" ${location.status === 'draft' ? 'selected' : ''}>Draft</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Current Image</label>
                            ${location.image_url ? `<img src="${location.image_url}" alt="${location.title}" class="img-fluid mb-2" style="max-height: 200px;"><br>` : ''}
                            <label class="form-label">Update Image</label>
                            <input type="file" class="form-control" name="location_image" accept="image/*">
                            <small class="text-white">Leave empty to keep current image</small>
                        </div>
                    </div>
                `;
                
                document.getElementById('editLocationForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editLocationModal')).show();
            } catch (error) {
                console.error('Error fetching location data:', error);
                alert('Error loading location data. Please try again.');
            }
        }
        
        // Edit Employee Function
        async function editEmployee(employeeId) {
            try {
                const response = await fetch(`get_employee.php?id=${employeeId}`);
                const employee = await response.json();
                
                const formHtml = `
                    <input type="hidden" name="employee_id" value="${employee.id}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" value="${employee.first_name}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="${employee.last_name}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="${employee.email}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" value="${employee.phone || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Position</label>
                            <select class="form-select" name="position" required>
                                <option value="manager" ${employee.position === 'manager' ? 'selected' : ''}>Manager</option>
                                <option value="developer" ${employee.position === 'developer' ? 'selected' : ''}>Developer</option>
                                <option value="designer" ${employee.position === 'designer' ? 'selected' : ''}>Designer</option>
                                <option value="sales" ${employee.position === 'sales' ? 'selected' : ''}>Sales Executive</option>
                                <option value="support" ${employee.position === 'support' ? 'selected' : ''}>Support Staff</option>
                                <option value="admin" ${employee.position === 'admin' ? 'selected' : ''}>Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="department" required>
                                <option value="technology" ${employee.department === 'technology' ? 'selected' : ''}>Technology</option>
                                <option value="sales" ${employee.department === 'sales' ? 'selected' : ''}>Sales</option>
                                <option value="marketing" ${employee.department === 'marketing' ? 'selected' : ''}>Marketing</option>
                                <option value="operations" ${employee.department === 'operations' ? 'selected' : ''}>Operations</option>
                                <option value="support" ${employee.department === 'support' ? 'selected' : ''}>Customer Support</option>
                                <option value="hr" ${employee.department === 'hr' ? 'selected' : ''}>Human Resources</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary ($)</label>
                            <input type="number" step="0.01" class="form-control" name="salary" value="${employee.salary}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hire Date</label>
                            <input type="date" class="form-control" name="hire_date" value="${employee.hire_date}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active" ${employee.status === 'active' ? 'selected' : ''}>Active</option>
                                <option value="inactive" ${employee.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2">${employee.address || ''}</textarea>
                        </div>
                    </div>
                `;
                
                document.getElementById('editEmployeeForm').innerHTML = formHtml;
                new bootstrap.Modal(document.getElementById('editEmployeeModal')).show();
            } catch (error) {
                console.error('Error fetching employee data:', error);
                alert('Error loading employee data. Please try again.');
            }
        }
        
        // Smooth scrolling for sidebar navigation
        document.querySelectorAll('.sidebar-menu a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Custom report form submission
        document.getElementById('customReportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams();
            
            for (let [key, value] of formData) {
                if (value) params.append(key, value);
            }
            
            if (params.get('format') === 'pdf') {
                window.location.href = 'admin_dashboard.php?export_pdf=1&' + params.toString();
            } else {
                alert('CSV export would be generated here. In a real implementation, this would trigger a CSV download.');
                // window.location.href = 'export_csv.php?' + params.toString();
            }
        });
    </script>
</body>
</html>