<?php

session_start();


    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "regms";

    $data=mysqli_connect($host,$user,$password,$db);

    $sql="SELECT * FROM user WHERE usertype='Student' && status='Enrolled' ";
    $result=mysqli_query($data,$sql);

    $sql2="SELECT * FROM user WHERE usertype='admin'";
    $result2=mysqli_query($data,$sql2);

    $stud_course = [];
    $sql3 = "SELECT course_name FROM courses";
    $result3 = mysqli_query($data, $sql3);

    if ($result3) {
        while ($row = mysqli_fetch_assoc($result3)) {
            $stud_course[] = $row['course_name']; 
        }
    }
    
    
    

    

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
    <title>Student List</title>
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

@media print {
    #sidebar, #content nav {
        display: none !important;
    }

    body {
        margin: 0;
        padding: 0;
        font-size: 12pt; 
        font-family: 'Poppins', sans-serif;
    }

    table {
        width: 100%;
        border-collapse: collapse; 
    }

    th, td {
        border: 1px solid #000; 
        padding: 8px;
        text-align: left; 
    }
    th:nth-child(7), th:nth-child(6),
    td:nth-child(7), td:nth-child(6){
        display: none;
    }

    h3 {
        margin-top: 30px;
        margin-bottom: 20px;
        text-align: center;
    }

    button, a {
        display: none; 
    }

    .table-data.first {
        display: block;
    }
    .head i{
        display: none;
    }
    .btn.hide{
        display: none;
    }
    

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
    background: #008000;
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
.btn-download:hover{
    opacity: 0.9;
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
    padding: 16px 5px;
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
#content main .table-data .todo h3{
    margin-top: 5px;
    margin-bottom: 16px;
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
    width: 70px;
    height: 70px;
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








.btn{
    align-items: center;
    justify-content: center;
    display: flex;
}
.btnn{
    background: #212D61;
    color: white;
    border-radius: 10px;
    padding: 15px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
    
}
.btnn:hover{
    background: #4A71C1;
    font-weight: 700;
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
        <a href="dashboard.php" class="brand">
            <img src="image/au-logo.webp">
            <span class="brand">AdminHub</span>
        </a>
        <ul class="side-menu top">
            <li>
                <a href="dashboard.php">
                    <i class='bx bxs-dashboard'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admission2.php">
                    <i class="fas fa-user-plus"></i>
                    <span class="text">Admission</span>
                </a>
            </li>
            <li>
                <a href="enrollees.php">
                    <i class="fas fa-users"></i>
                    <span class="text">Enrollees</span>
                </a>
            </li>
            <li class="active">
                <a href="student_list.php">
                    <i class="fas fa-user-graduate"></i>
                    <span class="text">Student List</span>
                </a>
            </li>
            <li>
                <a href="hiring_teachers.php">
                    <i class="fas fa-user-tie"></i>
                    <span class="text">Hiring Teachers</span>
                </a>
            </li>
            <li>
                <a href="teacher_list.php">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span class="text">Teacher List</span>
                </a>
            </li>
            <li>
                <a href="courses.php">
                    <i class="fas fa-book"></i>
                    <span class="text">Courses</span>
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
            <a href="#" class="profile">
                <i class="fas fa-user-circle"></i>
            </a>
        </nav>

        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Student List</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Student List</a>
                        </li>
                    </ul>
                </div>
                <a href="#" class="btn-download" onclick="printFirstTable(); return false;">
                    <i class='bx bxs-cloud-download' ></i>
                    <span class="text">Print Document</span>
                </a>
            </div>



            <div class="table-data" id="printFirst">
                <div class="recent">
                    <div class="head">
                        <h3>List of Enrolled Student</h3>
                        <a href="#" class="btn hide" style="background: #008000;" onclick="openAddStudentPopup(); return false;">Add New Student</a>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                    <table>
                        <head>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Course</th>
                                <th>Password</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </head>
                        <?php

                        while($info=$result->fetch_assoc()){

                        ?>
                    <tbody>
                        <td><?php echo "{$info['name']}"; ?></td>
                        <td><?php echo "{$info['email']}"; ?></td>
                        <td><?php echo "{$info['phone']}"; ?></td>
                        <td><?php echo "{$info['stud_course']}"; ?></td>
                        <td><?php echo "{$info['password']}"; ?></td>
                        <td>
                            <a class='btn' onClick='openUpdatePopup(<?php echo $info['id']; ?>); return false;'>Update</a>
                        </td>
                        <td>
                            <a class='btn' onClick="confirmDelete('<?php echo $info['id']; ?>'); return false;" style='background:red;'>Delete</a>
                        </td>
                    </tbody>
                    <?php } ?>
                    </table>
                </div>
            </div>

                

            

                



<!----------------------------Popup--------------------------------------------------->




<div id="message-popup" class="popup" style="display: none; background: rgba(0, 0, 0, 0.5)">
    <div class="popup-content">
        <span class="close-buttonn" onclick="closePopup()">&times;</span>
        <p id="popup-message"></p>
    </div>
</div>

<div class="container" id="update-student-popup" style="background: rgba(0, 0, 0, 0.5);">
        <div class="box form-box" id="popup">
        <div class="close-button" onclick="closePopUp()">
                <img src="image/back-button.png">
            </div>
            <header>Update Student</header>
            <form action="update.php" method="POST">
            <input type="hidden" name="student_id" id="student_id" value="">
                <div class="field input">
                    <label for="name">Username</label>
                    <input type="text" name="name" id="name" value="<?php echo "{$info['name']}"; ?>" autocomplete="off" required>
                </div> 
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo "{$info['email']}"; ?>" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="phone">Phone</label>
                    <input type="number" name="phone" id="phone" value="<?php echo "{$info['phone']}"; ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="stud_course">Course</label>
                    <select name="stud_course" id="stud_course" required>
                        <option value="" disabled>Select a course</option>
                        <?php foreach ($stud_course as $course): ?>
                            <option value="<?php echo htmlspecialchars($course); ?>" <?php echo (isset($info['stud_course']) && $info['stud_course'] === $course) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="text" name="password" id="password" value="<?php echo "{$info['password']}"; ?>" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="update_student" value="Update" required>
                </div>
            </form>
        </div>
     </div>

    

<div id="delete-popup" class="popup" style="display: none; background: rgba(0, 0, 0, 0.5);">
    <div class="popup-content">
        <p style="padding-bottom: 10px; font-size: 18px; font-weight: 600;">Are you sure you want to delete this?</p>
        <button class="btn" id="confirm-delete" onclick="executeDelete()">Yes, Delete</button>
        <button class="btn" style="background: red; margin-top: -36px; float:right;" onclick="closeDeletePopup()">Cancel</button>
    </div>
</div>

<div id="success-popup" class="popup" style="display: none; background: rgba(0, 0, 0, 0.5);">
    <div class="popup-content">
        <p id="success-message" style="font-size: 18px; font-weight: 600;"></p>
        <span class="close-buttonn" onclick="closeSuccessPopup()">&times;</span>
    </div>
</div>


<div id="add-popup" class="popup" style="display: none; background: rgba(0, 0, 0, 0.5)">
    <div class="popup-content">
        <span class="close-buttonn" onclick="closePopup()">&times;</span>
        <p id="popup-add"></p>
    </div>
</div>





<!-- Add Student Popup -->
<div class="container" id="add-student-popup" style="display: none; background: rgba(0,0,0,0.5);">
    <div class="box form-box" id="popup">
        <div class="close-button" onclick="closeAddStudentPopup()">
            <img src="image/back-button.png">
        </div>
        <header>Add Student</header>
        <form action="add-student.php" method="POST">
            <div class="field input">
                <label for="name">Username</label>
                <input type="text" name="name" id="add_name" autocomplete="off" required>
            </div>

            <div class="field input">
                <label for="email">Email</label>
                <input type="email" name="email" id="add_email" autocomplete="off" required>
            </div>

            <div class="field input">
                <label for="phone">Phone</label>
                <input type="number" name="phone" id="add_phone" autocomplete="off" required>
            </div>

            <div class="field input">
                <label for="stud_course">Course</label>
                <select name="stud_course" id="add_stud_course" required>
                    <option value="">Select a course</option>
                    <?php foreach ($stud_course as $course): ?>
                        <option value="<?php echo htmlspecialchars($course); ?>">
                            <?php echo htmlspecialchars($course); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="field">
                <input type="submit" class="btn" id="submit" name="add_student" value="Add Student" required>
            </div>
        </form>
    </div>
</div>
                
                






<!--------------------JAVASCRIPT-------------------------------------------------------------->
    <script>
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



        function printFirstTable(){
            var printContents =document.getElementById('printFirst').innerHTML;
            var originalContents =document.body.innerHTML;

            document.body.innerHTML =printContents;
            window.print();
            document.body.innerHTML =originalContents;
            location.reload();
        }





        function openUpdatePopup(student_id) {
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "update.php?student_id=" + student_id, true);
            xhr.onload = function() {
                if (this.status == 200) {
                    const studentData = JSON.parse(this.responseText);
                    document.getElementById('name').value = studentData.name;
                    document.getElementById('email').value = studentData.email;
                    document.getElementById('phone').value = studentData.phone;
                    document.getElementById('password').value = studentData.password;
                    document.getElementById('student_id').value = studentData.id; 

                    const courseSelect = document.getElementById('stud_course');
                    courseSelect.value = studentData.stud_course; 

                    document.getElementById('update-student-popup').style.display = 'block';
                }
            };
            xhr.send();
        }
        function closePopUp(){
            document.getElementById('update-student-popup').style.display='none';
        }

        window.addEventListener('load', function() {
        // Check for the add student message
            <?php if (isset($_SESSION['message'])): ?>
                document.getElementById('popup-message').innerText = "<?php echo addslashes($_SESSION['message']); ?>";
                document.getElementById('message-popup').style.display = 'block';
                <?php unset($_SESSION['message']); ?> // Clear the message after displaying
            <?php endif; ?>

            // Check for the update message
            <?php if (isset($_SESSION['message3'])): ?>
                document.getElementById('popup-message').innerText = "<?php echo addslashes($_SESSION['message3']); ?>";
                document.getElementById('message-popup').style.display = 'block';
                <?php unset($_SESSION['message3']); ?> // Clear the message after displaying
            <?php endif; ?>
        });

        function closePopup() {
            document.getElementById('message-popup').style.display = 'none';
            location.reload();
        }










        let studentIdToDelete = null;
        function confirmDelete(studentId) {
            studentIdToDelete = studentId;
            document.getElementById('delete-popup').style.display = 'block'; 
        }
        function executeDelete() {
            if (studentIdToDelete) {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", 'delete.php?student_id=' + studentIdToDelete, true);
                xhr.onload = function() {
                    if (this.status === 200) {
                        const response = JSON.parse(this.responseText);
                        if (response.success) { 
                            showSuccessPopup(response.message || "Student successfully deleted.");
                            removeRowFromTable(studentIdToDelete); 
                        } else {
                            alert("Failed to delete student: " + response.message);
                        }
                    } else {
                        alert("Error deleting student. Please try again.");
                    }
                    closeDeletePopup(); 
                };
                xhr.send();
            }
        }

        function removeRowFromTable(studentId) {
            const rows = document.querySelectorAll('.table-data tbody tr'); 
            rows.forEach(row => {
                const idCell = row.querySelector('td:nth-child(5)'); // Assuming ID is in the 5th column
                if (idCell && idCell.innerText.trim() == studentId) { // Use trim() to avoid whitespace issues
                    row.remove(); 
                }
            });
        }

        function showSuccessPopup(message) {
            document.getElementById('success-message').innerText = message;
            document.getElementById('success-popup').style.display = 'block'; 
        }

        function closeSuccessPopup() {
            document.getElementById('success-popup').style.display = 'none';
            location.reload();
        }

        function closeDeletePopup() {
            document.getElementById('delete-popup').style.display = 'none'; 
        }
        


        function openAddStudentPopup() {
            document.getElementById('add-student-popup').style.display = 'block';
        }

        function closeAddStudentPopup() {
            document.getElementById('add-student-popup').style.display = 'none';
        }

        function showAddPopup(message) {
            document.getElementById('popup-add').innerText = message;
            document.getElementById('add-popup').style.display = 'block'; 
        }

        function closeAddPopup() {
            document.getElementById('add-popup').style.display = 'none';
            location.reload(); 
        }

        




    </script>
    
</body>
</html>