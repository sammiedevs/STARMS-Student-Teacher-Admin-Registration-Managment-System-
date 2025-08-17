<?php

error_reporting(0);
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);

if ($data->connect_error) {
    die("Connection Error: " . $data->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email']) && isset($_POST['password']) && isset($_POST['usertype'])) {
        $id = $_POST['id'];
        $name = $_POST['email'];
        $pass = $_POST['password'];
        $usert = $_POST['usertype'];

        if (!in_array($usert, ['student', 'teacher', 'admin'])) {
            header("Location: error.php");
            exit;
        }

        $stmt = $data->prepare("SELECT * FROM user WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $name, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        $row = $result->fetch_assoc();

        if ($row) {
            if (strtolower($row["usertype"]) == $usert) { 
                $_SESSION['email'] = $name;
                $_SESSION['usertype'] = $usert;
                $_SESSION['stud_course'] = $row['stud_course'];
                $_SESSION['t_course'] = $row['t_course'];
                $_SESSION['course'] = $row['course'];
                $_SESSION['teacher'] = $row['teacher'];
                $_SESSION['user_id']=$row['id'];
                $_SESSION['name']=$row['name'];
                if ($usert == "student") {
                    header("Location: student_dashboard.php");
                } elseif ($usert == "teacher") {
                    header("Location: teacher_dashboard.php");
                } elseif ($usert == "admin") {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                $_SESSION['error_message'] = "User  type does not match.";
                echo "<script>alert('User  type does not match.');</script>";
                header("location: index.php");
            }
        } else {
            $_SESSION['error_message'] = "Invalid email or password.";
            echo "<script>alert('Invalid email or password.');</script>";
            header("location: index.php");
        }
    } else {
        $_SESSION['error_message'] = "All fields are required.";
        echo "<script>alert('All fields are required.');</script>";
        header("location: index.php");
    }
}