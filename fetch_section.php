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

// Fetch sections
$query = "SELECT DISTINCT section FROM schedule"; 
$result = mysqli_query($data, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $section = htmlspecialchars($row['section']);
        echo "<option value='$section'>$section</option>";
    }
} else {
    echo "Error fetching sections: " . mysqli_error($data);
}

mysqli_close($data);
