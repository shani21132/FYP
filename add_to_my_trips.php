<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['trip_id'])) {
    $user_id = $_SESSION['user_id'];
    $trip_id = (int)$_POST['trip_id'];
    
    // Get recommended trip details
    $trip_query = $conn->prepare("SELECT * FROM recommended_trips WHERE id = ?");
    $trip_query->bind_param("i", $trip_id);
    $trip_query->execute();
    $trip = $trip_query->get_result()->fetch_assoc();
    
    if ($trip) {
        $title = $trip['title'];
        $city = $trip['city'];
        $country = $trip['country'];
        $description = $trip['description'];
        $budget = ($trip['min_budget'] + $trip['max_budget']) / 2;
        $category = $trip['category'];
        
        // Calculate dates based on duration
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d', strtotime("+{$trip['duration']} days"));
        
        $insert_query = $conn->prepare("
            INSERT INTO trips (user_id, title, description, city, country, start_date, end_date, budget, category, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'planning')
        ");
        $insert_query->bind_param(
            "isssssdds", 
            $user_id, 
            $title, 
            $description, 
            $city, 
            $country, 
            $start_date, 
            $end_date, 
            $budget, 
            $category
        );
        
        if ($insert_query->execute()) {
            // Increment popularity
            $conn->query("UPDATE recommended_trips SET popularity = popularity + 1 WHERE id = $trip_id");
            
            $_SESSION['success_message'] = "Trip added to your travel plans successfully!";
        } else {
            $_SESSION['error_message'] = "Error adding trip to your plans. Please try again.";
        }
    }
}

header("Location: recommended_trips.php");
exit();
?>