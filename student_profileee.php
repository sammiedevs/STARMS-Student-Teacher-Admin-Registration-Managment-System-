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

    $data=mysqli_connect($host,$user,$password,$db);

    $name=$_SESSION['email'];

    $sql="SELECT * FROM user WHERE email='$name'";


    $result=mysqli_query($data,$sql);

    $info=$result->fetch_assoc();


    if(isset($_POST['update_profile'])){
        $s_name=$_POST['name'];
        $s_phone=$_POST['phone'];
        $s_password=$_POST['password'];

        $sql2="UPDATE user SET name='$s_name', phone='$s_phone',password='$s_password' WHERE email='$name'";


        $result2=mysqli_query($data,$sql2);

        if($result2){
            $_SESSION['message']='Your profile has been updated!';
            header('location:student_profile.php');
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
    <title>Student Profile</title>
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

<div class="content">
        
        <div class="container">
        <div class="box form-box">
            <header>My Profile</header>
            <form action="#" method="POST">

                <div class="mes" style="font-size: 18px; font-weight:700; color:red;" >
                <?php

                if($_SESSION['email'] = $name){
                    if(isset($_SESSION['message'])){
                        echo $_SESSION['message'];
                    } 
                    if ($_SERVER['REQUEST_METHOD'] == 'GET' && !isset($_GET['no_refresh'])) {
                        unset($_SESSION['message']);
                    }
                }
                

                ?>
                </div>

                <div class="field input">
                    <label for="name" style="margin-top:10px;">Name</label>
                    <input type="text" name="name" id="name" value="<?php echo "{$info['name']}"; ?>" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="phone">Phone</label>
                    <input type="number" name="phone" id="phone" value="<?php echo "{$info['phone']}"; ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="text" name="password" id="password" value="<?php echo "{$info['password']}"; ?>" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="update_profile" value="Update" required>
                </div>
            </form>
        </div>
     </div>
    </div>

    

</body>
</html>