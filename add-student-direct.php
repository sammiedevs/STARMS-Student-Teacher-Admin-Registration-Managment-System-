<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = mysqli_connect($host, $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['add_student'])) {
    $username = $_POST['name'];
    $user_email = $_POST['email'];
    $user_phone = $_POST['phone'];
    $user_password = "1234";
    $usertype = "Student";
    $user_cc = $_POST['stud_course'];

    // Check for existing user
    $check = "SELECT * FROM user WHERE name=? OR email=?";
    $stmt = $data->prepare($check);
    $stmt->bind_param("ss", $username, $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row_count = $result->num_rows;

    if ($row_count > 0) {
        echo json_encode(['success' => false, 'message' => 'Username or Email Already Exist. Try Another One.']);
    } else {
        // Insert new user
        $stmt = $data->prepare("INSERT INTO user(email, name, phone, usertype, password, stud_course) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $user_email, $username, $user_phone, $usertype, $user_password, $user_cc);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data Uploaded Successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Upload Failed: ' . $stmt->error]);
        }
    }

    $stmt->close();
    $data->close();
    exit; // Ensure to exit after sending the response
}
?>