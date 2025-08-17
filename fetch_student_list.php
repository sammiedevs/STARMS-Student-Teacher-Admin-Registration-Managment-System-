<?php
// Database connection settings
$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

// Create a connection
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the section from the query string
$section = $_GET['section'];

// Query to retrieve student names for the selected section
$student_sql = "SELECT name FROM user WHERE section = ?"; // Adjust this query as necessary
$student_stmt = $conn->prepare($student_sql);
$student_stmt->bind_param("s", $section);
$student_stmt->execute();
$student_result = $student_stmt->get_result();

// Display the students in the table body
if ($student_result->num_rows > 0) {
    while ($student_row = $student_result->fetch_assoc()) {
        echo "<tr><td>" . htmlspecialchars($student_row["name"]) . "</td><td>" . htmlspecialchars($section) . "</td></tr>";
    }
} else {
    echo "<tr><td colspan='2'>No students found. Please select a Section.</td></tr>";
}

// Close the statement and connection
$student_stmt->close();
$conn->close();
?>