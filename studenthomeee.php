<?php

session_start();

    if(!isset($_SESSION['email'])){
        header("location:login.php");
    }
    elseif($_SESSION['usertype']=="admin"){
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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Student Dashboard</title>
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
    .sidenav{
        background: #C1E1C1;
        border: 5px solid #355e3b;
        float: inline-start;
        margin-left: -5px;
    }

    body{
        background: #F0EAD6;
    }

</style>

<body>
    
<?php

include 'student_sidebar.php';

?>

    <div class="wel" hidden style="margin-bottom:80px; padding: 10px 10px">
        <p hidden>Welcome Student, <?php echo $Dname ?>. </p>
    </div>
    <div class="wel" style="margin-top:50px; display:flex; justify-content: space-between; align-items: center;">
        <p style="margin-left:30px;">Welcome Student, <span style="color: #f59d37;"> <?php echo $Dname ?>!</span></p>
        <img src="image/thesis.png" style="width:200px; height:auto; margin-right:30px;">
    </div>

    

</body>
</html>