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

    $query = "SELECT name, email, phone FROM admission WHERE id = ?";
    $stmt = $data->prepare($query);
    $stmt->bind_param("i", $application_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $a_name = $row['name'];
        $a_email = $row['email'];
        $a_phone = $row['phone'];
        $usertype = 'Admin';
        $a_pass = '1234';

        $insert_sql = "INSERT INTO user (name, email, phone, usertype, password) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $data->prepare($insert_sql);
        $insert_stmt->bind_param("sssss", $a_name, $a_email, $a_phone, $usertype, $a_pass);
        $insert_result = $insert_stmt->execute();

        if ($insert_result) {
            $delete_sql = "DELETE FROM admission WHERE id = ?";
            $delete_stmt = $data->prepare($delete_sql);
            $delete_stmt->bind_param("i", $application_id);
            $delete_stmt->execute();

            echo json_encode(['success' => true, 'message' => 'Application Approved Successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error saving user data.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No application found.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No application ID provided.']);
}
?>