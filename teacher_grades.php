<?php
session_start();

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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $teacher_id = $_SESSION['user_id'];
    if (empty($teacher_id)) {
        $_SESSION['message'] = "Teacher ID is not set in the session.";
    } else {
        $student_id = $_POST['student_id'];
        $subject = $_POST['subject'];
        $grade = $_POST['grade'];

        // Prepare and bind the insert statement
        $grade_sql = "INSERT INTO grades (student_id, teacher_id, subject, grade) VALUES (?, ?, ?, ?)";
        $grade_stmt = $data->prepare($grade_sql);
        
        if ($grade_stmt) {
            $grade_stmt->bind_param("iisd", $student_id, $teacher_id, $subject, $grade);
            
            // Execute the insert statement
            if ($grade_stmt->execute()) {
                $_SESSION['message'] = "Grade assigned successfully!";
            } else {
                $_SESSION['message'] = "Error assigning grade: " . $grade_stmt->error;
            }

            // Close the prepared statement for the grade
            $grade_stmt->close();
        } else {
            $_SESSION['message'] = "Error preparing statement: " . $data->error;
        }
    }
}

// Fetch sections for the dropdown
$sections_sql = "SELECT section FROM sections"; // Assuming you have a sections table
$sections_result = $data->query($sections_sql);

// Fetch subjects for the logged-in teacher
$teacher_id = $_SESSION['user_id'];
$subject_sql = "SELECT subj FROM schedule WHERE teacher_id = ?";
$subject_stmt = $data->prepare($subject_sql);
$subject_stmt->bind_param("i", $teacher_id);
$subject_stmt->execute();
$subject_result = $subject_stmt->get_result();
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
    <title>GradeBook</title>
</head>
<style>

.table-data {
    background: white;
    border-radius: 30px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin: 10px 0;
}

.table-data h1 {
    font-size: 24px;
    color: #161041;
    margin-bottom: 5px;
}

.table-data label {
    font-weight: 600;
    color: #161041;
    display: block;
    margin-bottom: 5px;
}

.table-data select,
.table-data textarea,
.table-data input[type="date"] {
    width: 100%;
    padding: 5px;
    border: 1px solid #eee;
    border-radius: 5px;
    margin-bottom: 5px;
    font-size: 16px;
}
.table-data textarea{
    margin-top: -25px;
}

.table-data input[type="submit"] {
    background-color: #212D61;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 15px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
    width: 100%;
}

.table-data input[type="submit"]:hover {
    background-color: #3b5a9a;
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
    th:nth-child(5), th:nth-child(6),
    td:nth-child(5), td:nth-child(6){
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

    .table-data.second {
        display: none; 
    }
    #printSecond{
        display: none;
    }
}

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
    margin-top: -30px;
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
    border: none;
    cursor: pointer;
    color: white;
    font-size: 16px;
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
    flex-direction: column;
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
    text-align: center;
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
            <li>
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
            <li class="active">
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
                    <h1>Gradebook</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="#">Gradebook</a>
                        </li>
                    </ul>
                </div>
                <button style="display:none;" class="btn-download" onclick="printFirstTable()" style="margin-left: 20px;">
                    <i class='bx bx-cloud-download'></i>
                    <p>Print PDF</p>
                </button>
            </div>



            <div class="table-data" id="printFirst">
                <h1>Grade Students</h1>
                <form action="" method="POST">
                    <label for="section">Section:</label>
                    <select id="section" name="section" required onchange="fetchStudents(this.value)">
                        <option value="">Select a section</option>
                        <?php while ($section = $sections_result->fetch_assoc()): ?>
                            <option value="<?php echo $section['section']; ?>"><?php echo htmlspecialchars($section['section']); ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label for="student_id">Student:</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">Select a student</option>
                        <!-- Students will be populated here based on selected section -->
                    </select>

                    <label for="subject">Subject:</label>
                    <select id="subject" name="subject" required>
                        <?php while ($subject = $subject_result->fetch_assoc()): ?>
                            <option value="<?php echo $subject['subj']; ?>"><?php echo htmlspecialchars($subject['subj']); ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label for="grade">Grade:</label>
                    <input style="margin-bottom: 20px; padding:10px; border: 1px solid #eee;" type="number" id="grade" name="grade" step="0.01" min="0" max="100" required>

                    <input type="submit" value="Assign Grade">
                </form>
            </div>


        </main>

    </section>








<!--------------------Popup-------------------------------------------------------------->
<div id="message-popup" class="popup" style="display: none; background: rgba(0, 0, 0, 0.5)">
    <div class="popup-content">
        <span class="close-buttonn" onclick="closePopup()">&times;</span>
        <p id="popup-message"></p>
    </div>
</div>






<!--------------------JAVASCRIPT-------------------------------------------------------------->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchStudents(section) {
            if (section) {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", "fetch_students.php?section=" + section, true);
                xhr.onload = function () {
                    if (this.status === 200) {
                        document.getElementById('student_id').innerHTML = this.responseText;
                    }
                };
                xhr.send();
            } else {
                document.getElementById('student_id').innerHTML = '<option value="">Select a student</option>';
            }
        }

        function toggleGradeInput() {
            const subjectSelect = document.getElementById('subject');
            const gradeInput = document.getElementById('grade');
            const selectedSubject = subjectSelect.value;

            // Enable or disable the grade input based on the selected subject
            if (selectedSubject === 'P1' || selectedSubject === 'P2' || selectedSubject === 'P3') {
                gradeInput.disabled = false; // Enable the input
            } else {
                gradeInput.disabled = true; // Disable the input
                gradeInput.value = ''; // Clear the input value
            }
        }
</script>


    <script>

    function openPopup(){
        document.getElementById('message-popup').style.display = 'block';
    }

    function closePopup() {
        document.getElementById('message-popup').style.display = 'none';
    }

    window.addEventListener('load', function() {
        <?php if (isset($_SESSION['message'])): ?>
            document.getElementById('popup-message').innerText = "<?php echo addslashes($_SESSION['message']); ?>";
            document.getElementById('message-popup').style.display = 'block';
            <?php unset($_SESSION['message']); ?> 
        <?php endif; ?>
    })

            function printFirstTable(){
            var printContents =document.getElementById('printFirst').innerHTML;
            var originalContents =document.body.innerHTML;

            document.body.innerHTML =printContents;
            window.print();
            document.body.innerHTML =originalContents;
            location.reload();
        }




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