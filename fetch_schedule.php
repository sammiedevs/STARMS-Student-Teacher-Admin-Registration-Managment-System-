// fetch_schedule.php
<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);
$student_email = $_SESSION['email'];
$day = isset($_POST['day']) ? intval($_POST['day']) : 1; 

$sql_course = "SELECT stud_course, section FROM user WHERE email = ?";
$stmt_course = mysqli_prepare($data, $sql_course);
mysqli_stmt_bind_param($stmt_course, 's', $student_email);
mysqli_stmt_execute($stmt_course);
$result_course = mysqli_stmt_get_result($stmt_course);

if (mysqli_num_rows($result_course) > 0) {
    $course_row = mysqli_fetch_assoc($result_course);
    $course = $course_row['stud_course'];
    $section = $course_row['section'];

    $sql_schedule = "SELECT subj, time, room, teacher FROM schedule WHERE course = ? AND day = ? AND section = ?";
    $stmt_schedule = mysqli_prepare($data, $sql_schedule);
    mysqli_stmt_bind_param($stmt_schedule, 'sss', $course, $day, $section);
    mysqli_stmt_execute($stmt_schedule);
    $result_schedule = mysqli_stmt_get_result($stmt_schedule);

    if (mysqli_num_rows($result_schedule) > 0) {
        while ($row = mysqli_fetch_assoc($result_schedule)) {
            $sched = htmlspecialchars($row['subj']);
            $sched2 = htmlspecialchars($row['time']);
            $sched3 = htmlspecialchars($row['room']);
            $sched4 = htmlspecialchars($row['teacher']);
            echo "<tr><td>$sched</td><td>$sched2</td><td>$sched3</td><td>$sched4</td></tr>";
        }
    } else {
        echo "<tr><td style='text-align: center; color: gray;'>No schedule for today.</td></tr>";
    }
} else {
    echo "No course found for this student.";
}