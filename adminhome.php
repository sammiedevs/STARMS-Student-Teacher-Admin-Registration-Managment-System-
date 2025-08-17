<?php

session_start();

    if(!isset($_SESSION['email'])){
        header("location:login.php");
    }
    elseif($_SESSION['usertype']=="student"){
        header("location:login.php");
    }

    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "regms";

    $data = new mysqli($host, $user, $password, $db);

    $sql=mysqli_query($data,"SELECT * FROM user WHERE email='".$_SESSION['email']."'");

    while($result = mysqli_fetch_assoc($sql)){
        $Dname=$result['name'];
    }

    $query_s="SELECT COUNT(*) as total_students FROM user WHERE usertype='student'";
    $result_s = mysqli_query($data, $query_s);
    $row_s =  mysqli_fetch_assoc($result_s);
    $total_s = $row_s['total_students'];

    $query_t="SELECT COUNT(*) as total_teacher FROM user WHERE usertype='teacher'";
    $result_t = mysqli_query($data, $query_t);
    $row_t =  mysqli_fetch_assoc($result_t);
    $total_t = $row_t['total_teacher'];

    $query_c="SELECT COUNT(*) as total_course FROM courses";
    $result_c = mysqli_query($data, $query_c);
    $row_c =  mysqli_fetch_assoc($result_c);
    $total_c = $row_c['total_course'];

    $query_a="SELECT COUNT(*) as total_admin FROM user WHERE usertype='admin'";
    $result_a = mysqli_query($data, $query_a);
    $row_a =  mysqli_fetch_assoc($result_a);
    $total_a = $row_a['total_admin'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Admin Dashboard</title>
</head>

<style>
    ul{
        width: 16%;
        height: 100%;
        float: left;
        position: fixed;
        padding-top: 48px;
        text-align: left;
    }

    ul li{
        list-style: none;
        padding-bottom: 30px;
        font-size: 18px;
        display: block;
        line-height: normal;
        padding-left: 20px;
        padding-right: 20px;
    }

    ul li a{
        font-weight: 500;
    }
    .fbox{
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
    
    
</style>

<body>
    
<?php

include 'admin_sidebar.php';

?>


    <div class="wel" hidden style="margin-bottom:80px; padding: 10px 10px">
        <p hidden>Welcome Admin, <?php echo $Dname ?>.</p>
    </div>

    <div class="wel" style="margin-top:50px;">
        <p>Welcome Admin, <span style="color: #f59d37;"> <?php echo $Dname ?>.</span></p>
    </div>

    <div>

    <div class="con">
        <form action="">
            <div class="fbox">
                <img src="image/graduated.png" alt="" class="logos"> 
                <p class="num" style="color:#f59d37;"> <?php echo $total_s; ?> Students</p>
                <p>Total Number of Students Enrolled</p>
            </div>

            <div class="fbox">
                <img src="image/teacher.png" alt="" class="logos">
                <p class="num" style="color:#f59d37;"> <?php echo $total_t; ?> Teachers</p>
                <p>Total Number of Teachers Hired</p>
            </div>

            <div class="fbox">
                <img src="image/course.png" alt="" class="logos">
                <p class="num" style="color:#f59d37;"> <?php echo $total_c; ?> Courses</p>
                <p>Total Number of Courses Available</p>
            </div>

            <div class="fbox">
                <img src="image/admin.png" alt="" class="logos" style="margin-left: 240px;">
                <p class="num" style="color:#f59d37;"> <?php echo $total_a; ?> Admins</p>
                <p>Total Number of Admins</p>
            </div>

            <div class="fbox" style="width: 90%; height:fit-content;">
                <h2>Recent Admin List</h2>
                
                    <?php
                    $query_recent_admin = "SELECT * FROM user WHERE usertype='admin' ORDER BY id DESC LIMIT 5";
                    $result_recent_admin = mysqli_query($data, $query_recent_admin);
                    
                    if (!$result_recent_admin) {
                        echo "Error: " . mysqli_error($data);
                    } else {
                        if (mysqli_num_rows($result_recent_admin) > 0) {
                            while($row_recent_admin = mysqli_fetch_assoc($result_recent_admin)){
                                $recent_admin_name = $row_recent_admin['name'];
                                $recent_admin_email = $row_recent_admin['email'];
                                echo "<li style='font-size:18px;'>$recent_admin_name ($recent_admin_email)</li>";
                            }
                        } else {
                            echo "<li>No recent admin enrollments found.</li>";
                        }
                    }
                    ?>
                    <button onclick="window.location.href='view_admin.php'" type="button" class="btn" style="margin-top:10px;">View All</button>
            </div>

            <div class="fbox" style="width: 90%; height:fit-content; margin-top:30px;">
                <h2>Recent Admissions</h2>
                    <?php
                    $query_recent_admission = "SELECT * FROM admission ORDER BY id DESC LIMIT 5";
                    $result_recent_admission = mysqli_query($data, $query_recent_admission);
                    
                    if (!$result_recent_admission) {
                        echo "Error: " . mysqli_error($data);
                    } else {
                        if (mysqli_num_rows($result_recent_admission) > 0) {
                            while($row_recent_admission = mysqli_fetch_assoc($result_recent_admission)){
                                $recent_admission_name = $row_recent_admission['name'];
                                $recent_admission_email = $row_recent_admission['email'];
                                echo "<li style='font-size:18px;'>$recent_admission_name ($recent_admission_email)</li>";
                            }
                        } else {
                            echo "<li>No recent admissions enrollments found.</li>";
                        }
                    }
                    ?>
                    <button onclick="window.location.href='admission.php'" type="button" class="btn" style="margin-top:10px;">View All</button>
            </div>

            <div class="fbox" style="width: 90%; height:fit-content;">
                <h2>Recent Students Enrollment</h2>
                
                    <?php
                    $query_recent_students = "SELECT * FROM user WHERE usertype='student' ORDER BY id DESC LIMIT 5";
                    $result_recent_students = mysqli_query($data, $query_recent_students);
                    
                    if (!$result_recent_students) {
                        echo "Error: " . mysqli_error($data);
                    } else {
                        if (mysqli_num_rows($result_recent_students) > 0) {
                            while($row_recent_students = mysqli_fetch_assoc($result_recent_students)){
                                $recent_student_name = $row_recent_students['name'];
                                $recent_student_email = $row_recent_students['email'];
                                $recent_student_course = $row_recent_students['stud_course'];
                                echo "<li style='font-size:18px;'>$recent_student_name ($recent_student_email)</li>";
                            }
                        } else {
                            echo "<li>No recent student enrollments found.</li>";
                        }
                    }
                    ?>
                    <button onclick="window.location.href='view_student.php'" type="button" class="btn" style="margin-top:10px;">View All</button>
            </div>

            <div class="fbox" style="width: 90%; height:fit-content;">
                <h2>Recent Teachers Hired</h2>
                    <?php
                    $query_recent_teacher = "SELECT * FROM user WHERE usertype='teacher' ORDER BY id DESC LIMIT 5";
                    $result_recent_teacher = mysqli_query($data, $query_recent_teacher);
                    
                    if (!$result_recent_teacher) {
                        echo "Error: " . mysqli_error($data);
                    } else {
                        if (mysqli_num_rows($result_recent_teacher) > 0) {
                            while($row_recent_teacher = mysqli_fetch_assoc($result_recent_teacher)){
                                $recent_teacher_name = $row_recent_teacher['name'];
                                $recent_teacher_email = $row_recent_teacher['email'];
                                echo "<li style='font-size:18px;'>$recent_teacher_name ($recent_teacher_email)</li>";
                            }
                        } else {
                            echo "<li>No recent teacher enrollments found.</li>";
                        }
                    }
                    ?>
                    <button onclick="window.location.href='view_teacher.php'" type="button" class="btn" style="margin-top:10px;">View All</button>
            </div>

            <div class="fbox" style="width: 90%; height:fit-content;">
                <h2>Recent Courses Available</h2>
                    <?php
                    $query_recent_course = "SELECT * FROM courses ORDER BY course_id DESC LIMIT 5";
                    $result_recent_course = mysqli_query($data, $query_recent_course);
                    
                    if (!$result_recent_course) {
                        echo "Error: " . mysqli_error($data);
                    } else {
                        if (mysqli_num_rows($result_recent_course) > 0) {
                            while($row_recent_course = mysqli_fetch_assoc($result_recent_course)){
                                $recent_course_name = $row_recent_course['course_name'];
                                $recent_course_email = $row_recent_course['course_code'];
                                echo "<li style='font-size:18px;'>$recent_course_name ($recent_course_email)</li>";
                            }
                        } else {
                            echo "<li>No recent teacher enrollments found.</li>";
                        }
                    }
                    ?>
                    <button onclick="window.location.href='view_course.php'" type="button" class="btn" style="margin-top:10px;">View All</button>
            </div>


        </form>
    </div>

    </div>

    

</body>
</html>