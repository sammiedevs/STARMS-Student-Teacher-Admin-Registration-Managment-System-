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

if (isset($_POST['edit'])) {
    $id = mysqli_real_escape_string($data, $_POST['student_id']);
    $name = mysqli_real_escape_string($data, $_POST['name']);
    $phone = mysqli_real_escape_string($data, $_POST['phone']);
    $address = mysqli_real_escape_string($data, $_POST['address']);
    $emergency = mysqli_real_escape_string($data, $_POST['emergency']);
    $password = mysqli_real_escape_string($data, $_POST['password']);

    $query = "UPDATE user SET name='$name', phone='$phone', address='$address', emergency='$emergency', password='$password' WHERE id='$id'";

    if ($data->query($query) === TRUE) {
        $_SESSION['message'] = 'Student Data Updated Successfully.';
    } else {
        $_SESSION['message'] = 'Failed to Update Student Data: ' . $data->error;
    }

    header("Location: student_prof.php");
    exit();
}
