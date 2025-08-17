<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);

if ($data->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $data->connect_error]));
}

if (isset($_GET['application_id'])) {
    $user_id = (int)$_GET['application_id'];

    $query = "SELECT name, email, phone, t_course FROM user WHERE id = ?";
    $stmt = $data->prepare($query);
    
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            $a_name = $row['name'];
            $a_email = $row['email'];
            $a_phone = $row['phone'];
            $a_course = $row['t_course'];
            $status = "Hired";
            $a_usertype = "Teacher";
            $a_pass = "1234"; 
            
            $sql = "INSERT INTO user (email, name, phone, t_course, status, usertype, password) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $data->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sssssss", $a_email, $a_name, $a_phone, $a_course, $status, $a_usertype, $a_pass);
                $result = $stmt->execute();

                if ($result) {
                    $delete_sql = "DELETE FROM user WHERE id = ?";
                    $delete_stmt = $data->prepare($delete_sql);
                    if ($delete_stmt) {
                        $delete_stmt->bind_param("i", $user_id);
                        $delete_result = $delete_stmt->execute();

                        if ($delete_result) {
                            echo json_encode(['success' => true, 'message' => 'Application Approved Successfully.']);
                        } else {
                            echo json_encode(['success' => false, 'message' => 'Error removing application.']);
                        }
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Error preparing delete statement.']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error approving application.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Error preparing insert statement.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No application found.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error preparing query.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No application ID provided.']);
}

$data->close();
?>