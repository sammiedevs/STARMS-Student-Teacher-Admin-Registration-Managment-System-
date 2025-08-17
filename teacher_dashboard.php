<?php

session_start();

   

    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "regms";

    $data = new mysqli($host, $user, $password, $db);

    $sql=mysqli_query($data,"SELECT * FROM user WHERE email='".$_SESSION['email']."'");

    while($result = mysqli_fetch_assoc($sql)){
        $Dname=$result['name'];
    }


    $query_s="SELECT COUNT(*) as total_students FROM user WHERE usertype='student' && status='Enrolled' ";
    $result_s = mysqli_query($data, $query_s);
    $row_s =  mysqli_fetch_assoc($result_s);
    $total_s = $row_s['total_students'];

    $query_t="SELECT COUNT(*) as total_teacher FROM user WHERE usertype='teacher' && status='Hired'";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Teacher Dashboard</title>
</head>
<style>

.popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 2000;
}
.btn{
    display: flex;
    align-items: center;
    justify-content: center;
}

.popup-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    z-index: 2100;
}
#popup-message{
    font-size: 20px;
    font-weight: 600;
    color: #161041;
    padding-right: 50px;
    margin-top: 5px;
}

.close-buttonn {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close-buttonn:hover,
.close-buttonn:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
    
.container{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 2000;
}

#popup{
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    z-index: 2100;
}

.close-button img{
    position: absolute;
    right: 0;
    margin: 10px 30px;
    cursor: pointer;
    font-size: 25px;
    transform: transform 0.3s;
    cursor: pointer;
    width: 40px;
    height: 40px;
    margin-top: -5px;
    }

.close-button img:hover {
    opacity: 0.9;
}

.btnn{
    background: #F59D37;
    border: none;
    border-radius: 20px;
    padding: 3px 10px 3px 10px;
    margin-top: 10px;
    cursor: pointer;
    font-weight: 400;
}
.btnn:hover{
    background: #F8C019;
}
.sched{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    list-style-type: none;
    margin-bottom: 15px;
    border-bottom: 1px solid #eee;
    font-size: 18px;
}
.sched li{
    width: 100%;
    cursor: pointer;
}
.sched li.activee{
    font-weight: 700;
    border-bottom: 1px solid #F8C019;
    color: #F59D37;
}
.tr th{
    font-weight: 500;
}







html{
    overflow-x: hidden;
}
body{
    background: #eee;
    overflow-x: hidden;
}
#sidebar{
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100%;
    background: white;
    z-index: 2000;
    transition: .3s ease;
    overflow-x: hidden;
    scrollbar-width: none;
}
#sidebar::--webkit-scrollbar{
    display: none;
}
#sidebar.hide{
    width: 60px;
}
ul{
    text-align: left;
}
span{
    color: #161041;
}
i{
    color: #161041;
}
#sidebar .brand{
    font-size: 26px;
    font-weight: 700;
    height: 56px;
    display: flex;
    align-items: center;
    color: #212D61;
    position: sticky;
    top: 0;
    left: 0;
    background: white;
    z-index: 500;
    margin-top: 20px;
}
#sidebar .brand img{
    width: 100px;
    height: auto;
    display: flex;
    justify-content: center;
    margin-top: 15px;
    margin-left: 10px;
    margin-right: 5px;
    transition: width 0.3s ease; 
}
#sidebar.hide .brand img {
    width: 50px;
    margin-top: -25px; 
    transition: width 0.3s ease; 
}
#sidebar .side-menu{
    width: 100%;
    margin-top: auto;
}
#sidebar .side-menu.top {
    margin-top: 70px; 
}
#sidebar .side-menu li{
    width: 99%;
    height: 48px;
    background: transparent;
    margin-left: 6px;
    border-radius: 48px 0 0 48px;
    padding: 4px;
}
#sidebar .side-menu li.active {
    background: #eee;
    position: relative;
}
#sidebar .side-menu li.active::before{
    content: '';
    position: absolute;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    top: -40px;
    right: 0;
    box-shadow: 20px 20px 0 #eee;
    z-index: -1;
}
#sidebar .side-menu li.active::after{
    content: '';
    position: absolute;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    bottom: -40px;
    right: 0;
    box-shadow: 20px -20px 0 #eee;
    z-index: -1;
}
#sidebar .side-menu li a{
    width: 100%;
    height: 100%;
    background: white;
    display: flex;
    align-items: center;
    border-radius: 48px;
    font-size: 16px;
    white-space: nowrap;
    overflow-x: hidden;
    justify-content: flex-start;
    font-weight: 600;
}
#sidebar .side-menu li.active a {
    background: #eee;
}
#sidebar .side-menu li.active a i, #sidebar .side-menu li.active a span{
    color: #4A71C1;
}
#sidebar.hide .side-menu li a{
    width: calc(48px - (4px * 2));
    transition: width .3s ease;
}

#sidebar .side-menu.top li a:hover i,
#sidebar .side-menu.top li a:hover span {
    color: #4A71C1;
    font-weight: 600;
    transition: 0.3s ease;
}
#sidebar .side-menu li a .bx, .fas{
    min-width: calc(60px  - ((4px + 6px) * 2));
    display: flex;
    justify-content: center;
    transition: 0.3s ease;

}


/****Content****/
#content{
    position: relative;
    width: calc(100% - 280px);
    left: 280px;
    transition: .3s ease;
}
#sidebar.hide ~ #content{
    width: calc(100% - 60px);
    left: 60px;
}


#content nav {
    height: 56px;
    background: white;
    padding: 0 24px;
    display: flex;
    align-items: center;
    grid-gap: 24px;
    position: sticky;
    top: 0;
    left: 0;
    z-index: 1000;
}
#content nav::before{
    content: '';
    position: absolute;
    width: 40px;
    height: 40px;
    bottom: -40px;
    left: 0;
    border-radius: 50%;
    box-shadow: -20px -20px 0 white;
}
#content nav a {
    color: black;
}
#content nav .bx.bx-menu{
    cursor: pointer;
}
#content nav .nav-link{
    font-size: 16px;
    transition: .3s ease;
}
#content nav .nav-link:hover{
    color: #F8C019;
}
#content nav form {
    max-width: 400px;
    width: 100%;
    margin-right: auto;
}
#content nav form .form-input{
    display: flex;
    align-items: center;
    height: 36px;
}
#content nav form .form-input input{
    flex-grow: 1;
    padding: 0 16px;
    height: 100%;
    border: none;
    background: #eee;
    border-radius: 36px 0 0 36px;
    outline: none;
    width: 100%;
}
#content nav form .form-input button{
    width: 36px;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #eee;
    font-size: 18px;
    border: none;
    outline: none;
    border-radius: 0 36px 36px 0;
    box-shadow: none;
    cursor: pointer;
}
#content nav .notification{
    font-size: 20px;
    position: relative;
}
#content nav .notification .num{
    position: absolute;
    top: -6px;
    right: -6px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid white;
    background: #AA4A44;
    color: white;
    font-weight: 700;
    font-size: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
}
#content nav .profile i{
    position: relative;
    font-size: 25px;
}



/****Main****/
#content main{
    width: 100%;
    padding: 36px 24px;
    max-height: calc(100vh - 56px);
    overflow-y: auto;
}
#content main .head-title{
    display: flex;
    align-items: center;
    justify-content: space-between;
    grid-gap: 16px;
    flex-wrap: wrap;
}
#content main .head-title .left h1{
    font-size: 36px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #161041;
}
#content main .head-title .left .breadcrumb{
    display: flex;
    align-items: center;
    list-style-type: none;
    grid-gap: 16px;
}
#content main .head-title .left .breadcrumb li{
    color: #161041;
}
#content main .head-title .left .breadcrumb li a{
    color: gray;
    pointer-events: none;
}
#content main .head-title .left .breadcrumb li a.active{
    color: #4A71C1;
    pointer-events: unset;
}
#content main .head-title .btn-download{
    height: 36px;
    padding: 0 16px;
    border-radius: 36px;
    background: #4A71C1;
    display: flex;
    justify-content: center;
    align-items: center;
    grid-gap: 10px;
    font-weight: 500;
}
#content main .head-title .btn-download span, 
#content main .head-title .btn-download i{
    color: white;
}




#content main .box-info{
    list-style-type: none;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    grid-gap: 24px;
    margin-top: 36px;
}
#content main .box-info li {
    padding: 24px;
    background: white;
    border-radius: 20px;
    display: flex;
    align-items: center;
    grid-gap: 24px;
}
#content main .box-info li .bx{
    width: 80px;
    height: 80px;
    border-radius: 10px;
    font-size: 36px;
    display: flex;
    justify-content: center;
    align-items: center;
}
#content main .box-info li:nth-child(1) .bx{
    background: lightblue;
    color: #212D61;
}
#content main .box-info li:nth-child(2) .bx{
    background: lightpink;
    color: #AA4A44;
}
#content main .box-info li:nth-child(3) .bx{
    background: lightgoldenrodyellow;
    color: #F59D37;
}
#content main .box-info li .text h3{
    font-size: 24px;
    font-weight: 600;
}




#content main .table-data{
    display: flex;
    flex-wrap: wrap;
    grid-gap: 24px;
    margin-top: 24px;
    width: 100%;
    color: #161041;
}
#content main .table-data > div{
    border-radius: 20px;
    background: white;
    padding: 24px;
    overflow: auto;
}
#content main .table-data .head{
    display: flex;
    align-items: center;
    grid-gap: 16px;
    margin-bottom: 24px;
}
#content main .table-data .head h3{
    margin-right: auto;
    font-size: 24px;
    font-weight: 600;
}
#content main .table-data .head .bx{
    cursor: pointer;
}
#content main .table-data .recent{
    flex-grow: 1;
    flex-basis: 500px;
}
#content main .table-data .recent table{
    width: 100%;
    border-collapse: collapse;
}
#content main .table-data .recent table th{
    padding-bottom: 12px;
    font-size: 13px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
#content main .table-data .recent table td{
    padding: 16px 0;
}
#content main .table-data .recent table tr td:first-child{
    display: flex;
    align-items: center;
    grid-gap: 12px;
    padding-left: 6px;
}
#content main .table-data .recent table tbody tr:hover{
    background: #eee;
}
#content main .table-data .recent table tr td .status{
    font-size: 12px;
    padding: 6px 16px;
    color: white;
    border-radius: 20px;
    font-weight: 700;
    letter-spacing: 0.5px;
}
#content main .table-data .recent table tr td .status.completed{
    background: #008000;
}
#content main .table-data .recent table tr td .status.pending{
    background: #FFA500;
}

#content main .table-data .todo{
    flex-grow: 1;
    flex-basis: 300px;
}
#content main .table-data .todo ul li{
    list-style-type: none;
}
#content main .table-data .todo .todo-list{
    width: 100%;
}
#content main .table-data .todo .todo-list li{
    width: 100%;
    margin-bottom: 16px;
    background: #eee;
    border-radius: 10px;
    padding: 14px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-left: 10px solid;
}
#content main .table-data .todo .todo-list li .bx{
    cursor: pointer;
}
#content main .table-data .todo .todo-list li.completed{
    border-left: 10px solid #008000;
}
#content main .table-data .todo .todo-list li.not-completed{
    border-left: 10px solid #FFA500;
}
#content main .table-data .todo .todo-list li:last-child{
    margin-bottom: 0;
}


.logos{
    width: 90px;
    height: 90px;
    margin-left: 10px;
    padding: 7px;
    border-radius: 10px;
}
.box-info li:nth-child(1) .logos {
    background: #4A71C1;
}

.box-info li:nth-child(2) .logos {
    background: #F59D37;
}

.box-info li:nth-child(3) .logos {
    background: #AA4A44;
}










@media screen and (max-width: 768px){
    #sidebar{
        width: 200px;
    }
    #content{
        width: calc(100% - 60px);
        left: 200px;
    }
    #content nav .nav-link{
        display: none;
    }
}

@media screen and (max-width: 576px){
    #content nav form .form-input input{
        display: none;
    }
    #content nav form .form-input button{
        width: auto;
        height: auto;
        background: transparent;
        border-radius: none;
    }
    #content nav form.show .form-input input{
        display: block;
        width: 100%;
    }
    #content nav form.show .form-input button{
        width: 36px;
        height: 100%;
        border-radius: 0 36px 36px 0;
        background: #eee;
    }
    #content nav form.show ~ .notification,
    #content nav form.show ~ .profile{
        display: none;
    }
    #content main .box-info{
        grid-template-columns: 1fr;
    }
    #content main .table-data .head{
        min-width: 420px;
    }
    #content main .table-data .recent table{
        min-width: 420px;
    }
    #content main .table-data .todo .todo-list{
        min-width: 420px;
    }
}




</style>





















<body>

    <section id="sidebar">
        <a href="teacher_dashboard.php" class="brand">
            <img src="image/au-logo.webp">
            <span class="brand">Teacher Dashboard</span>
        </a>
        <ul class="side-menu top">
            <li class="active">
                <a href="teacher_dashboard.php">
                    <i class='bx bxs-dashboard'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="teacher_class.php">
                    <i class="fas fa-user"></i>
                    <span class="text">Manage Class</span>
                </a>
            </li>
            <li>
                <a href="teacher_task.php">
                    <i class="fas fa-tasks"></i>
                    <span class="text">Assignments</span>
                </a>
            </li>
            <li>
                <a href="teacher_grades.php">
                    <i class="fas fa-pencil-alt"></i>
                    <span class="text">Gradebook</span>
                </a>
            </li>
            
        </ul>
        <ul class="side-menu">
            <li>
                <a href="#">
                    <i class="fas fa-cog"></i>
                    <span class="text">Settings</span>
                </a>
            </li>
            <li>
                <a href="index.php">
                    <i style="color: #AA4A44;" class="fas fa-sign-out-alt"></i>
                    <span style="color: #AA4A44;" class="text">Logout</span>
                </a>
            </li>
        </ul>
    </section>

    <section id="content">
        <nav>
            <i class='bx bx-menu'></i>
            <a href="#" class="nav-link">Categories</a>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Search...">
                    <button type="submit" class="search-btn"><i class='bx bx-search-alt-2'></i></button>
                </div>
            </form>
            <a href="#" class="notification">
                <i class='bx bxs-bell' ></i>
                <span class="num">8</span>
            </a>
            <a href="student_prof.php" class="profile">
                <i class="fas fa-user-circle"></i>
            </a>
        </nav>

        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Teacher Dashboard</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Home</a>
                        </li>
                    </ul>
                </div>
                <a href="#" class="btn-download" style="display: none;">
                    <i class='bx bxs-cloud-download'  ></i>
                    <span class="text" >Download PDF</span>
                </a>
            </div>

            <ul class="box-info">
                <li>
                    <img src="image/assignment.png" class="logos"> 
                    <span class="text">
                        <h3>Assignments</h3>
                        <p>Assign tasks to your class.</p>
                        <button onclick="openTask(); return false;" class="btnn">View All</button>
                    </span>
                </li>
                <li>
                    <img src="image/score.png" class="logos">
                    <span class="text">
                        <h3>Gradebook</h3>
                        <p>Input and view your student grades.</p>
                        <button onclick="openGrade(); return false;" class="btnn">View All</button>
                    </span>
                </li>
                <li>
                    <img src="image/school.png" class="logos">
                    <span class="text">
                        <h3>Class Attendance</h3>
                        <p>Monitor your student attendance.</p>
                        <button onclick="openTuition(); return false;" class="btnn">View All</button>
                    </span>
                </li>
            </ul>


            <div class="table-data">
                <div class="recent">
                    <div class="head">
                        <h3>My Schedule</h3>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                    <table>
                        <thead>
                        <ul class="sched">
                            <li class="activee" data-day="1">Monday</li>
                            <li data-day="2">Tuesday</li>
                            <li data-day="3">Wednesday</li>
                            <li data-day="4">Thursday</li>
                            <li data-day="5">Friday</li>
                            <li data-day="6">Saturday</li>
                        </ul>
                            <tr class="tr">
                                <th>Subject Code</th>
                                <th>Time</th>
                                <th>Room</th>
                                <th>Class Section</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                        <?php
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
                                    echo "<p>No course found for this teacher.</p>";
                                }
                            } else {
                                echo "Error fetching teacher information: " . mysqli_error($data);
                            }

                            mysqli_stmt_close($stmt_teacher);
                        } else {
                            echo "Error preparing teacher statement: " . mysqli_error($data);
                        }
                        ?>


                        
                        </tbody>
                    </table>
                </div>
                <div class="todo">
                <div class="head">
                        <h3>To-Do List</h3>
                        <i class='bx bx-plus' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                    <ul class="todo-list">
                        <li class="completed">
                            <p>To-Do List</p>
                            <i class='bx bx-dots-vertical-rounded' ></i>
                        </li>
                        <li class="not-completed">
                            <p>To-Do List</p>
                            <i class='bx bx-dots-vertical-rounded' ></i>
                        </li>
                        <li class="completed">
                            <p>To-Do List</p>
                            <i class='bx bx-dots-vertical-rounded' ></i>
                        </li>
                        <li class="not-completed">
                            <p>To-Do List</p>
                            <i class='bx bx-dots-vertical-rounded' ></i>
                        </li>
                        <li class="completed">
                            <p>To-Do List</p>
                            <i class='bx bx-dots-vertical-rounded' ></i>
                        </li>
                    </ul>
                </div>
            </div>
        </main>

    </section>








<!--------------------Popup-------------------------------------------------------------->
<div class="container" id="task-popup" style="display:none; background:rgba(0, 0, 0, 0.5);">
        <div class="box form-box" id="popup">
            <div class="close-button" onclick="closeTask()">
                <img src="image/back-button.png">
            </div>
            <header>Tasks Assigned</header>
            <form action="#" method="POST">
                <div class="field input">
                    <label for="name" style="margin-top:10px;">No Assignments Yet.</label>
                </div> 
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="ok" value="OK" required>
                </div>
            </form>
        </div>
</div>

<div class="container" id="grade-popup" style="display:none; background:rgba(0, 0, 0, 0.5);">
        <div class="box form-box" id="popup">
            <div class="close-button" onclick="closeGrade()">
                <img src="image/back-button.png">
            </div>
            <header>Grade Overview</header>
            <form action="#" method="POST">
                <div class="field input">
                    <label for="name" style="margin-top:10px;">No Grades Yet.</label>
                </div> 
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="ok" value="OK" required>
                </div>
            </form>
        </div>
</div>

<div class="container" id="tuition-popup" style="display:none; background:rgba(0, 0, 0, 0.5);">
        <div class="box form-box" id="popup">
            <div class="close-button" onclick="closeTuition()">
                <img src="image/back-button.png">
            </div>
            <header>Tuition Overview</header>
            <form action="#" method="POST">
                <div class="field input">
                    <label for="name" style="margin-top:10px;">Not Allowed to view yet.</label>
                </div> 
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="ok" value="OK" required>
                </div>
            </form>
        </div>
</div>






<!--------------------JAVASCRIPT-------------------------------------------------------------->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Ensure the click event is bound only once
    $('.sched li').off('click').on('click', function() {
        $('.sched li').removeClass('activee'); // Remove active class from all
        $(this).addClass('activee'); // Add active class to the clicked item

        var day = $(this).data('day'); // Get the day from data attribute

        $.ajax({
            url: 'fetch_schedule_teacher.php', // The PHP file that will return the schedule
            type: 'POST',
            data: { day: day },
            success: function(data) {
                console.log(data); // Log the returned data for debugging
                $('tbody').html(data); // Replace the table body with the returned data
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });
});
</script>


    <script>

        function openTask() {
            document.getElementById('task-popup').style.display = 'block';
        }
        function closeTask(){
            document.getElementById('task-popup').style.display='none';
        }


        function openGrade() {
            document.getElementById('grade-popup').style.display = 'block';
        }
        function closeGrade(){
            document.getElementById('grade-popup').style.display='none';
        }


        function openTuition() {
            document.getElementById('tuition-popup').style.display = 'block';
        }
        function closeTuition(){
            document.getElementById('tuition-popup').style.display='none';
        }

        
        window.addEventListener('load', function() {
            <?php if (isset($_SESSION['message'])): ?>
                document.getElementById('popup-message').innerText = "<?php echo addslashes($_SESSION['message']); ?>";
                document.getElementById('message-popup').style.display = 'block';
                <?php unset($_SESSION['message']); ?> 
            <?php endif; ?>
        });

        function closePopup() {
            document.getElementById('message-popup').style.display = 'none';
            location.reload();
        }










        const allSideMenu = document.querySelectorAll('#sidebar .side-menu.top li a');
        allSideMenu.forEach(item=> {
            const li = item.parentElement;

            item.addEventListener('click', function(){
                allSideMenu.forEach(i=> {
                    i.parentElement.classList.remove('active');
                })
                li.classList.add('active');
            })
        });


        //Toggle sidebar
        const menuBar =document.querySelector('#content nav .bx.bx-menu');
        const sidebar =document.getElementById('sidebar');

        menuBar.addEventListener('click', function(){
            sidebar.classList.toggle('hide');
        });


        if(window.innerWidth < 768){
            sidebar.classList.add('hide');
        }

        const searchButton =document.querySelector('#content nav form .form-input button');
        const searchButtonIcon =document.querySelector('#content nav form .form-input button .bx');
        const searchForm =document.querySelector('#content nav form');

        searchButton.addEventListener('click', function(e){
            if(window.innerWidth < 576){
                e.preventDefault();
                searchForm.classList.toggle('show');
            }
        })


    </script>
    
</body>
</html>