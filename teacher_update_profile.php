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
            header('location:teacher_update_profile.php');
        }

    }

    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <title>Update My Profile</title>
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
        margin-left: 50%;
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
        background: #161041;
        border: 0;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: all .3s;
        margin-top: 10px;
        padding: 0px 10px;
    }
    .btn:hover{
        opacity: 0.82;
    }
    .submit{
        width: 100%;
    }

</style>

<body>
    
<div class="containerr">
    
<?php

include 'teacher_sidebar.php';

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