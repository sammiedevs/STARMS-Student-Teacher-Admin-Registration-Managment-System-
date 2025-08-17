<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);
if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

if (isset($_GET['application_id'])) {
    $application_id = $_GET['application_id'];

    $delete_sql = "DELETE FROM admission WHERE id = ?";
    $delete_stmt = $data->prepare($delete_sql);
    $delete_stmt->bind_param("i", $application_id);
    $delete_result = $delete_stmt->execute();

    if ($delete_result) {
        echo json_encode(['success' => true, 'message' => 'Application Rejected Successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error removing application.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No application ID provided.']);
}
