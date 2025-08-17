<?php
// Database connection parameters
$host = "localhost";
$user = "root";  
$password = "";  
$db = "regms";   

// Create a new database connection
$data = new mysqli($host, $user, $password, $db);

// Check connection
if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

if (isset($_GET['section'])) {
    $section = $_GET['section'];

    // Fetch students for the selected section
    $students_sql = "SELECT id, name FROM user WHERE section = '$section' AND usertype='student'";
    $students_result = $data->query($students_sql);

    if ($students_result->num_rows > 0) {
        while ($student = $students_result->fetch_assoc()) {
            echo '<option value="' . $student['id'] . '">' . htmlspecialchars($student['name']) . '</option>';
        }
    } else {
        echo '<option value="">No students found</option>';
    }
}
?>