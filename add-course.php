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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $name = trim($_POST['course_name']);
    $email = trim($_POST['description']);
    $filename = basename($_FILES['c_img']['name']);
        $dst = "./c_img/" . $filename;
        $dst_db = "c_img/" . $filename;

        if (!move_uploaded_file($_FILES['c_img']['tmp_name'], $dst)) {
            echo "Error uploading file: " . $_FILES['c_img']['error'];
            exit;
        }

    $insert_sql = "INSERT INTO courses (course_name, description, c_img) VALUES (?, ?, ?)";
    $stmt = $data->prepare($insert_sql);
    $stmt->bind_param("sss", $name, $email, $dst_db);

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Course added successfully.';
    } else {
        $_SESSION['message'] = 'Error adding course: ' . $stmt->error; 
    }
    $stmt->close();
    $data->close();

    // Redirect back to the teacher list page
    header("Location: courses.php");
    exit; 
}
?>