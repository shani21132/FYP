<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    exit();
}

if (isset($_GET['id'])) {
    $employee_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM employees WHERE id = $employee_id");
    
    if ($result && $result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($employee);
    } else {
        header('HTTP/1.1 404 Not Found');
    }
} else {
    header('HTTP/1.1 400 Bad Request');
}
?>