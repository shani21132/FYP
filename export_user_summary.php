<?php
session_start();
require_once 'connection.php';
error_reporting(0);
ob_clean();
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'tcpdf/tcpdf.php';


$user_id = $_SESSION['user_id'];

// Get user profile data
$user_query = $conn->prepare("SELECT username, email, first_name, last_name, created_at FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();

// Get all trips created by the user
$trips_query = $conn->prepare("
    SELECT id, title, city, country, start_date, end_date, status, created_at 
    FROM trips 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$trips_query->bind_param("i", $user_id);
$trips_query->execute();
$trips = $trips_query->get_result()->fetch_all(MYSQLI_ASSOC);

// Get all expenses
$expenses_query = $conn->prepare("
    SELECT e.*, t.title as trip_title 
    FROM expenses e 
    JOIN trips t ON e.trip_id = t.id 
    WHERE e.user_id = ? 
    ORDER BY e.created_at DESC
");
$expenses_query->bind_param("i", $user_id);
$expenses_query->execute();
$expenses = $expenses_query->get_result()->fetch_all(MYSQLI_ASSOC);

// Get expense splitting data
$expense_splitting_query = $conn->prepare("
    SELECT te.*, t.title as trip_title, u.username as paid_by_name,
           JSON_EXTRACT(te.split_among, '$.group_size') as group_size,
           JSON_EXTRACT(te.split_among, '$.per_person') as per_person
    FROM trip_expenses te 
    JOIN trips t ON te.trip_id = t.id 
    JOIN users u ON te.paid_by = u.id 
    WHERE t.user_id = ? 
    ORDER BY te.created_at DESC
");
$expense_splitting_query->bind_param("i", $user_id);
$expense_splitting_query->execute();
$expense_splitting = $expense_splitting_query->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$total_trips = count($trips);
$total_expenses = array_sum(array_column($expenses, 'amount'));
$total_shared_expenses = array_sum(array_column($expense_splitting, 'amount'));

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('QJ Travels');
$pdf->SetAuthor('QJ Travels System');
$pdf->SetTitle('User Activity Summary - ' . $user['username']);
$pdf->SetSubject('User Travel Activity Report');

// Set default header data
$pdf->SetHeaderData('', 0, 'QJ TRAVELS', 'User Activity Summary');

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
$pdf->Cell(0, 10, 'USER ACTIVITY SUMMARY', 0, 1, 'C');
$pdf->Ln(5);

// User Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'User Profile Information', 0, 1);
$pdf->SetFont('helvetica', '', 10);

$user_info = "Username: " . $user['username'] . "\n" .
             "Email: " . $user['email'] . "\n" .
             "Name: " . ($user['first_name'] ?? 'Not set') . " " . ($user['last_name'] ?? '') . "\n" .
             "Member Since: " . date('M j, Y', strtotime($user['created_at'])) . "\n" .
             "Total Trips: " . $total_trips . "\n" .
             "Total Expenses: $" . number_format($total_expenses, 2) . "\n" .
             "Total Shared Expenses: $" . number_format($total_shared_expenses, 2);

$pdf->MultiCell(0, 8, $user_info, 0, 'L');
$pdf->Ln(10);

// Trips Summary
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Trip History (' . $total_trips . ' trips)', 0, 1);
$pdf->SetFont('helvetica', '', 9);

if (!empty($trips)) {
    // Table header
    $pdf->SetFillColor(240, 240, 240);
    $pdf->SetTextColor(0);
    $pdf->SetFont('helvetica', 'B', 9);
    
    $header = array('Trip', 'Destination', 'Dates', 'Status');
    $w = array(60, 50, 50, 30);
    
    for($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    // Table data
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(0);
    $fill = false;
    
    foreach($trips as $trip) {
        $dates = date('M j, Y', strtotime($trip['start_date'])) . " - " . 
                 date('M j, Y', strtotime($trip['end_date']));
        
        $pdf->Cell($w[0], 6, substr($trip['title'], 0, 30), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[1], 6, $trip['city'] . ', ' . $trip['country'], 'LR', 0, 'L', $fill);
        $pdf->Cell($w[2], 6, $dates, 'LR', 0, 'L', $fill);
        $pdf->Cell($w[3], 6, ucfirst($trip['status']), 'LR', 0, 'C', $fill);
        $pdf->Ln();
        
        $fill = !$fill;
    }
    
    // Closing line
    $pdf->Cell(array_sum($w), 0, '', 'T');
} else {
    $pdf->Cell(0, 10, 'No trips found', 0, 1);
}
$pdf->Ln(10);

// Expenses Summary
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Expense History (' . count($expenses) . ' expenses)', 0, 1);
$pdf->SetFont('helvetica', '', 9);

if (!empty($expenses)) {
    // Table header
    $pdf->SetFillColor(240, 240, 240);
    $pdf->SetTextColor(0);
    $pdf->SetFont('helvetica', 'B', 9);
    
    $header = array('Description', 'Category', 'Amount', 'Date', 'Trip');
    $w = array(50, 30, 25, 30, 55);
    
    for($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    // Table data
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(0);
    $fill = false;
    
    foreach($expenses as $expense) {
        $pdf->Cell($w[0], 6, substr($expense['description'], 0, 25), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[1], 6, ucfirst($expense['category']), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[2], 6, '$' . number_format($expense['amount'], 2), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[3], 6, date('M j, Y', strtotime($expense['expense_date'])), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[4], 6, substr($expense['trip_title'], 0, 30), 'LR', 0, 'L', $fill);
        $pdf->Ln();
        
        $fill = !$fill;
    }
    
    // Closing line
    $pdf->Cell(array_sum($w), 0, '', 'T');
} else {
    $pdf->Cell(0, 10, 'No expenses found', 0, 1);
}
$pdf->Ln(10);

// Expense Splitting Summary
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Shared Expense History (' . count($expense_splitting) . ' shared expenses)', 0, 1);
$pdf->SetFont('helvetica', '', 9);

if (!empty($expense_splitting)) {
    // Table header
    $pdf->SetFillColor(240, 240, 240);
    $pdf->SetTextColor(0);
    $pdf->SetFont('helvetica', 'B', 9);
    
    $header = array('Description', 'Paid By', 'Amount', 'Group Size', 'Per Person', 'Trip');
    $w = array(45, 25, 20, 20, 20, 60);
    
    for($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    // Table data
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(0);
    $fill = false;
    
    foreach($expense_splitting as $expense) {
        $group_size = $expense['group_size'] ?? 'N/A';
        $per_person = isset($expense['per_person']) ? '$' . number_format($expense['per_person'], 2) : 'N/A';
        
        $pdf->Cell($w[0], 6, substr($expense['description'], 0, 25), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[1], 6, substr($expense['paid_by_name'], 0, 12), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[2], 6, '$' . number_format($expense['amount'], 2), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[3], 6, $group_size, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[4], 6, $per_person, 'LR', 0, 'R', $fill);
        $pdf->Cell($w[5], 6, substr($expense['trip_title'], 0, 30), 'LR', 0, 'L', $fill);
        $pdf->Ln();
        
        $fill = !$fill;
    }
    
    // Closing line
    $pdf->Cell(array_sum($w), 0, '', 'T');
} else {
    $pdf->Cell(0, 10, 'No shared expenses found', 0, 1);
}
$pdf->Ln(10);

// Total Summary
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Activity Summary', 0, 1);
$pdf->SetFont('helvetica', '', 10);

$summary = "Total Trips Created: " . $total_trips . "\n" .
           "Total Personal Expenses: $" . number_format($total_expenses, 2) . "\n" .
           "Total Shared Expenses: $" . number_format($total_shared_expenses, 2) . "\n" .
           "Overall Total Expenses: $" . number_format($total_expenses + $total_shared_expenses, 2) . "\n" .
           "Average per Trip: $" . ($total_trips > 0 ? number_format(($total_expenses + $total_shared_expenses) / $total_trips, 2) : '0.00') . "\n\n" .
           "Report Generated: " . date('F j, Y \a\t g:i A');

$pdf->MultiCell(0, 8, $summary, 0, 'L');

// Add footer note
$pdf->SetY(-30);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 10, 'This is an automated report generated by QJ Travels System. For any questions, contact support.', 0, 0, 'C');

// Close and output PDF document
$pdf->Output('user_activity_summary_' . $user['username'] . '_' . date('Y-m-d') . '.pdf', 'D');

// Close database connections
$user_query->close();
$trips_query->close();
$expenses_query->close();
$expense_splitting_query->close();
$conn->close();
?>