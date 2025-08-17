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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_teacher'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $t_course = trim($_POST['t_course']);
    $usertype = "Teacher";
    $password = "1234"; 
    $status = "Hired";

    $insert_sql = "INSERT INTO user (name, email, phone, t_course, usertype, password, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $data->prepare($insert_sql);
    $stmt->bind_param("sssssss", $name, $email, $phone, $t_course, $usertype, $password, $status);

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Teacher added successfully.';
    } else {
        $_SESSION['message'] = 'Error adding teacher: ' . $stmt->error; 
    }
    $stmt->close();
    $data->close();

    // Redirect back to the teacher list page
    header("Location: teacher_list.php");
    exit; 
}
?>