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

if (isset($_GET['admin_id'])) {
    $user_id = (int)$_GET['admin_id']; 
    $stmt = $data->prepare("DELETE FROM user WHERE ID = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Admin successfully deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete admin.']);
    }
    $stmt->close();
    $data->close();
    exit(); 
}

if (isset($_GET['student_id'])) {
    $user_id = (int)$_GET['student_id']; 
    $stmt = $data->prepare("DELETE FROM user WHERE ID = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Student successfully deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete student.']);
    }
    $stmt->close();
    $data->close();
    exit(); 
}


if (isset($_GET['teacher_id'])) {
    $user_id = (int)$_GET['teacher_id']; 
    $stmt = $data->prepare("DELETE FROM user WHERE ID = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Teacher successfully deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete teacher.']);
    }
    $stmt->close();
    $data->close();
    exit(); 
}



if (isset($_GET['course_id'])) {
    $course_id = (int)$_GET['course_id']; 
    $stmt = $data->prepare("DELETE FROM courses WHERE course_id = ?");
    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $data->error]);
        exit();
    }

    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        $_SESSION['message6'] = 'Course successfully deleted.';
        echo json_encode(['success' => true, 'message' => 'Course successfully deleted.']);
    } else {
        $_SESSION['message6'] = 'Failed to delete course.';
        echo json_encode(['success' => false, 'message' => 'Failed to delete course.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'No ID provided for deletion.']);
}

$data->close();
exit();