<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);
$teacher_email = $_SESSION['email'];
$day = isset($_POST['day']) ? intval($_POST['day']) : 1;  

$sql_teacher = "SELECT name, t_course FROM user WHERE email = ?";
$stmt_teacher = mysqli_prepare($data, $sql_teacher);

if ($stmt_teacher) {
    mysqli_stmt_bind_param($stmt_teacher, 's', $teacher_email);
    mysqli_stmt_execute($stmt_teacher);
    $result_teacher = mysqli_stmt_get_result($stmt_teacher);

    if ($result_teacher) {
        if (mysqli_num_rows($result_teacher) > 0) {
            $teacher_row = mysqli_fetch_assoc($result_teacher);
            $teacher_name = htmlspecialchars($teacher_row['name']);
            $course = $teacher_row['t_course'];

            $sql_schedule = "SELECT subj, time, room, section FROM schedule WHERE course = ? AND teacher = ? AND day = ?";
            $stmt_schedule = mysqli_prepare($data, $sql_schedule);

            if ($stmt_schedule) {
                mysqli_stmt_bind_param($stmt_schedule, 'sss', $course, $teacher_name, $day);
                mysqli_stmt_execute($stmt_schedule);
                $result_schedule = mysqli_stmt_get_result($stmt_schedule);

                if ($result_schedule) {
                    if (mysqli_num_rows($result_schedule) > 0) {
                        echo "<table>";
                        while ($row = mysqli_fetch_assoc($result_schedule)) {
                            $sched_subj = htmlspecialchars($row['subj']);
                            $sched_time = htmlspecialchars($row['time']);
                            $sched_room = htmlspecialchars($row['room']);
                            $sched_section = htmlspecialchars($row['section']);
                            echo "<tr><td>$sched_subj</td><td>$sched_time</td><td>$sched_room</td><td>$sched_section</td></tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<tr><td style='text-align: center; color: gray;'>No schedule for today.</td></tr>";
                    }
                } else {
                    echo "Error fetching schedule: " . mysqli_error($data);
                }

                mysqli_stmt_close($stmt_schedule);
            } else {
                echo "Error preparing schedule statement: " . mysqli_error($data);
            }
        } else {
            echo "<tr><td style='text-align: center; color: gray;'>No schedule for today.</td></tr>";
        }
    } else {
        echo "Error fetching teacher information: " . mysqli_error($data);
    }

    mysqli_stmt_close($stmt_teacher);
} else {
    echo "Error preparing teacher statement: " . mysqli_error($data);
}
?>
