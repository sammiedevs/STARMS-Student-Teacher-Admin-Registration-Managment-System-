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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $stud_course = trim($_POST['stud_course']);
    $usertype = "Student";
    $password = "1234"; 
    $status = "Enrolled";

    $insert_sql = "INSERT INTO user (name, email, phone, stud_course, usertype, password, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $data->prepare($insert_sql);
    $stmt->bind_param("sssssss", $name, $email, $phone, $stud_course, $usertype, $password, $status);

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Student added successfully.';
    } else {
        $_SESSION['message'] = 'Error adding student: ' . $stmt->error; 
    }
    $stmt->close();
    $data->close();

    // Redirect back to the student list page
    header("Location: student_list.php");
    exit; 
}
?>