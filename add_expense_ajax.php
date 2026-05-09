<?php
session_start();
require_once 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $trip_id = $_POST['trip_id'];
    $description = trim($_POST['description']);
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $currency = $_POST['currency'];
    $payment_method = $_POST['payment_method'];
    $paid_by = $_POST['paid_by'];
    $split_among = isset($_POST['split_among']) ? $_POST['split_among'] : [];
    $date = $_POST['date'];
    
    // Validate input
    if (empty($description) || empty($amount) || empty($category) || empty($split_among)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }
    
    // Verify trip ownership
    $trip = $conn->query("SELECT * FROM trips WHERE id = $trip_id AND user_id = $user_id")->fetch_assoc();
    if (!$trip) {
        echo json_encode(['success' => false, 'message' => 'Invalid trip']);
        exit();
    }
    
    // Convert split_among array to JSON
    $split_among_json = json_encode($split_among);
    
    // Insert expense
    $stmt = $conn->prepare("INSERT INTO trip_expenses (trip_id, expense_date, category, description, amount, currency, payment_method, paid_by, split_among) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssdssis", $trip_id, $date, $category, $description, $amount, $currency, $payment_method, $paid_by, $split_among_json);
    
    if ($stmt->execute()) {
        $expense_id = $conn->insert_id;
        
        // Recalculate balances
        calculateExpenseBalances($trip_id);
        
        // Get the newly added expense for response
        $new_expense = $conn->query("
            SELECT te.*, u.username as paid_by_name 
            FROM trip_expenses te 
            JOIN users u ON te.paid_by = u.id 
            WHERE te.id = $expense_id
        ")->fetch_assoc();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Expense added successfully!',
            'expense' => $new_expense
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding expense']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

// Include the calculateExpenseBalances function from the main file
function calculateExpenseBalances($trip_id) {
    global $conn;
    
    // Clear existing settlements
    $conn->query("DELETE FROM expense_settlements WHERE trip_id = $trip_id");
    
    // Get trip members and recalculate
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
    
    // Store settlements in database
    foreach ($settlements as $settlement) {
        $stmt = $conn->prepare("INSERT INTO expense_settlements (trip_id, from_user, to_user, amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $trip_id, $settlement['from_user'], $settlement['to_user'], $settlement['amount']);
        $stmt->execute();
    }
    
    return true;
}

function calculateMemberBalances($trip_id, $members) {
    global $conn;
    
    $balances = [];
    
    // Initialize balances
    foreach ($members as $member) {
        $balances[$member['id']] = [
            'username' => $member['username'],
            'total_paid' => 0,
            'total_share' => 0,
            'balance' => 0
        ];
    }
    
    // Calculate total paid by each member
    $paid_expenses = $conn->query("
        SELECT paid_by, SUM(amount) as total 
        FROM trip_expenses 
        WHERE trip_id = $trip_id 
        GROUP BY paid_by
    ")->fetch_all(MYSQLI_ASSOC);
    
    foreach ($paid_expenses as $expense) {
        if (isset($balances[$expense['paid_by']])) {
            $balances[$expense['paid_by']]['total_paid'] = $expense['total'];
        }
    }
    
    // Calculate total share for each member
    $all_expenses = $conn->query("SELECT * FROM trip_expenses WHERE trip_id = $trip_id")->fetch_all(MYSQLI_ASSOC);
    
    foreach ($all_expenses as $expense) {
        $split_among = json_decode($expense['split_among'], true);
        $split_count = count($split_among);
        
        if ($split_count > 0) {
            $share_per_person = $expense['amount'] / $split_count;
            
            foreach ($split_among as $member_id) {
                if (isset($balances[$member_id])) {
                    $balances[$member_id]['total_share'] += $share_per_person;
                }
            }
        }
    }
    
    // Calculate final balances
    foreach ($balances as $member_id => &$balance) {
        $balance['balance'] = $balance['total_paid'] - $balance['total_share'];
    }
    
    return $balances;
}

function calculateSettlements($balances) {
    $debtors = [];
    $creditors = [];
    
    foreach ($balances as $member_id => $balance) {
        if ($balance['balance'] < 0) {
            $debtors[] = [
                'id' => $member_id,
                'username' => $balance['username'],
                'amount' => abs($balance['balance'])
            ];
        } elseif ($balance['balance'] > 0) {
            $creditors[] = [
                'id' => $member_id,
                'username' => $balance['username'],
                'amount' => $balance['balance']
            ];
        }
    }
    
    // Sort by amount (descending)
    usort($debtors, function($a, $b) { return $b['amount'] <=> $a['amount']; });
    usort($creditors, function($a, $b) { return $b['amount'] <=> $a['amount']; });
    
    $settlements = [];
    $i = 0; $j = 0;
    
    while ($i < count($debtors) && $j < count($creditors)) {
        $debt = $debtors[$i]['amount'];
        $credit = $creditors[$j]['amount'];
        $settle_amount = min($debt, $credit);
        
        $settlements[] = [
            'from_user' => $debtors[$i]['id'],
            'from_username' => $debtors[$i]['username'],
            'to_user' => $creditors[$j]['id'],
            'to_username' => $creditors[$j]['username'],
            'amount' => $settle_amount
        ];
        
        $debtors[$i]['amount'] -= $settle_amount;
        $creditors[$j]['amount'] -= $settle_amount;
        
        if ($debtors[$i]['amount'] == 0) $i++;
        if ($creditors[$j]['amount'] == 0) $j++;
    }
    
    return $settlements;
}
?>