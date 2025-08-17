<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['usertype'] === 'admin') {
    header("location:login.php");
    exit;
}

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = new mysqli($host, $user, $password, $db);

if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

$name = $_SESSION['email'];
$course = $_SESSION['t_course'];

$sql = "SELECT * FROM user WHERE email = ?";
$stmt = $data->prepare($sql);
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();
$teacherInfo = $result ->fetch_assoc();

$sql2 = "SELECT * FROM user WHERE stud_course = ?";
$stmt2 = $data->prepare($sql2);
$stmt2->bind_param("s", $course);
$stmt2->execute();
$result2 = $stmt2->get_result();

$sql3 = "SELECT * FROM courses WHERE course_name = ?";
$stmt3 = $data->prepare($sql3);
$stmt3->bind_param("s", $course);
$stmt3->execute();
$result3 = $stmt3->get_result();




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <title>My Students</title>
</head>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet');
    *{
        margin: 0;
        padding: 0;
        outline: none;
        border: none;
        text-decoration: none;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }
    body{
        background: #F0EAD6;
    }

    .containerr{
        display: flex;
    }
    nav{
        position: relative;
        top: 0;
        bottom: 0;
        height: 100vh;
        left: 0;
        background: #161041;
        width: 280px;
        box-shadow: 0 20px 35px rgba(0,0,0,0.3);
    }
    .au-logo{
        text-align: center;
        display: flex;
        margin: 10px 0 0 0;;
    }

    .au-logo img{
        width: 100px;
        height: 100px;
        border-radius: 50%;
    }

    .au-logo span{
        font-weight: bold;
        padding-left: 15px;
        font-size: 18px;
        text-transform: uppercase;
    }
    a{
        position: relative;
        color: white;
        font-size: 14px;
        display: table;
        width: 280px;
        padding: 10px;
    }

    nav .fas{
        position: relative;
        width: 70px;
        height: 40px;
        top: 14px;
        font-size: 20px;
        text-align: center;
    }

    .nav-item{
        position: relative;
        top: 12px;
        margin-left: 10px;
    }
    a:hover{
        background: #212D61;
    }
    .logout{
        position: absolute;
        bottom: 0;
    }

    /***Main Section***/
    .main{
        position: relative;
        padding: 20px;
        width: 100%;
    }
    .main-top{
        display: flex;
        width: 100%;
    }
    .main-top i{
        position: absolute;
        right: 0;
        margin: 10px 30px;
        color: #161041;
        cursor: pointer;
    }
    .main-tasks{
        display: flex;
        margin-top: 20px;
    }
    .main-tasks .card{
        width: 25%;
        margin: 10px;
        background: #eee;
        text-align: center;
        border-radius: 20px;
        padding: 10px;
        box-shadow: 0 20px 35px rgba(0,0,0,0.2);
    }
    .main-tasks .card h3{
        margin: 10px;
        text-transform: capitalize;
    }
    .main-tasks .card p{
        font-size: 12px;
    }
    .main-tasks .card button{
        background: #f59d37;
        color: #161041;
        padding: 7px 15px;
        border-radius: 10px;
        margin-top: 15px;
        cursor: pointer;
    }
    .main-tasks .card button:hover{
        background: #F8C019;
    }
    .main-tasks .card i{
        font-size: 25px;
        padding: 10px;
    }

    /***Bottom section***/
    .main-class{
        margin-top: 20px;
        text-transform: capitalize;
    }
    .class-box{
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 25px 35px rgba(0,0,0,0.2);
    }
    .class-box ul{
        list-style: none;
        display: flex;
    }
    .class-box ul li{
        margin: 10px;
        color: #212D61;
        cursor: pointer;
    }
    .class-box ul .active{
        color: #f59d37;
        border-bottom: 1px solid #f59d37;
    }
    .class-box .class{
        display: flex;
    }
    .box{
        width: 33%;
        padding: 10px;
        margin: 10px;
        border-radius: 10px;
        background: #eee;
        box-shadow: 0 20px 25px rgba(0,0,0,0.1);
    }
    .box p{
        font-size: 12px;
        margin-top: 5px;
    }
    .box button{
        background: #f59d37;
        color: #161041;
        padding: 7px 10px;
        border-radius: 10px;
        margin-top: 3rem;
        cursor: pointer;
    }
    .box button:hover{
        background: #F8C019;
    }
    .box i{
        font-size: 7rem;
        float: right;
        margin: -20px 20px 20px 0;
    }
    .html{
        color: rgb(25, 94, 54);
    }

    /**Profile**/
    .container{
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 90vh;
        margin-left: 40%;
    }
    .box{
        background: #FAF9F6;
        display: flex;
        flex-direction: column;
        padding: 25px 25px;
        border-radius: 20px;
        box-shadow: 0 0 128px 0 rgba(0, 0, 0, 0, 1),
                    0 32px 64px -48px rgba(0, 0, 0, 0.5);
        
    }
    .form-box{
        width: 950px;
        margin: 0px 10px;
    }
    .form-box header{
        font-size: 30px;
        font-weight: 600;
        padding-bottom: 10px;
        border-bottom: 1px solid #F8C019;
        margin-bottom: 10px;
        color: #161041;
    }
    .form-box .field{
        display: flex;
        margin-bottom: 10px;
        flex-direction: column;

    }
    .form-box form .input input{
        height: 40px;
        width: 100%;
        font-size: 16px;
        padding: 0 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        outline: none;
    }
    .btn{
        height: 35px;
        background: #f59d37;
        border: 0;
        border-radius: 5px;
        color: #161041;
        font-size: 16px;
        cursor: pointer;
        transition: all .3s;
        margin-top: 10px;
        padding: 0px 10px;
        font-weight: 600;
        width: 100%;
    }
    .btn:hover{
        opacity: 0.82;
    }
    .submit{
        width: 100%;
    }

    .table_th{
        padding: 20px; 
        font-size: 17px;
        background: #161041;
        color: #f59d37;
    }
    .table_td{
        padding: 20px;
        background: white;
        opacity: 0.8;
        font-weight: 500;
    }

    .table_td td{
        padding: 20px;
    }
    .content {
            background: #eee;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 30%; 
            top: 20%;
            position: absolute;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #f59d37;
        }
        .profile-info {
            display: flex;
            flex-direction: column;
            
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: wheat;
            margin-bottom: 15px;
            color: #161041;
            font-weight: 500;
        }
        .profile-info span {
            font-weight: bold;
            color: #f59d37;
            font-size: 18px;
        }

        .back img{
            width: 100px;
            height: auto;
            cursor: pointer;
            margin-bottom: -30px;
        }
        .back img:hover{
            opacity: 0.8;
        }
        

</style>

<body>
    
<div class="containerr">
    
<?php

include 'teacher_sidebar.php';

?>
<div class="container">
<div class="content">
        <center>
        <h1>Student Data</h1>

        <div class="mes" style="font-size: 18px; font-weight:700; color:red;">

        </div>

        <table border="1px">
            <tr>
                <th class="table_th">Student Name</th>
                <th class="table_th">Section</th>
                <th class="table_th">Grade</th>
            </tr>


            <?php

            while ($studentInfo = $result2->fetch_assoc())  {
                echo "<tr class='table_td'>";
                echo "<td>" . htmlspecialchars($studentInfo['name']) . "</td>";
                echo "<td>" . htmlspecialchars($studentInfo['section']) . "</td>";
                echo "<td><a class='btn' href='grade_stud.php?student_id={$studentInfo['id']}'>Grade</a></td>";
                echo "</tr>";
                

             }

             ?>
        </table>
        
        <div class="back">
            <img src="image/back.png" onclick="location.href='subj_to_grade.php'">
        </div>

    </div>
    </center>
    </div>

</body>
</html>