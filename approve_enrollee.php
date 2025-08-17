<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = mysqli_connect($host, $user, $password, $db);

// Check connection
if (!$data) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]));
}

if (isset($_GET['application_id'])) {
    $application_id = intval($_GET['application_id']);
    
    // Prepare the SQL statement
    $sql = "UPDATE user SET status='Enrolled' WHERE id='$application_id'";
    
    // Execute the query
    if (mysqli_query($data, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Application approved successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to approve application: ' . mysqli_error($data)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}

// Close the database connection
mysqli_close($data);
?>