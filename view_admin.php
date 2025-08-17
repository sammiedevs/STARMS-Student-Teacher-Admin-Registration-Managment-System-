<?php
error_reporting(0);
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

    $data=mysqli_connect($host,$user,$password,$db);

    $sql="SELECT * FROM user WHERE usertype='admin'";

    $result=mysqli_query($data,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>View Admin List</title>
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

    .content center h1{
        margin-top: 200px;
        color: #161041;
    }
    .content{
        margin-bottom: 100px;
        padding-bottom: 200px;
    }
    .sidenav{
        background-image: url(image/navbar-bg.png);
        border: 5px solid #daa520;
        float: inline-start;
        margin-left: -5px;
    }
    .fbox{
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    table border{
        color:#DAA520;
    }
    body{
        background: #F0EAD6;
    }
</style>

<body>
    
<?php

    include 'admin_sidebar.php';

?>

    <div class="content">
        <center>
        <h1>Admin Data</h1>

        <div class="mes" style="font-size: 18px; font-weight:700; color:red;">
        <?php

        if($_SESSION['message']){
            echo $_SESSION['message'];
        }

        unset($_SESSION['message']);

        ?>
        </div>

        <table border="1px">
            <tr>
                <th class="table_th">Username</th>
                <th class="table_th">Email</th>
                <th class="table_th">Phone</th>
                <th class="table_th">Password</th>
                <th class="table_th">Delete</th>
                <th class="table_th">Update</th>
            </tr>


            <?php

            while($info=$result->fetch_assoc()){

            ?>
            <tr>
                <td class="table_td">
                <?php echo "{$info['name']}"; ?>
                </td>
                <td class="table_td">
                <?php echo "{$info['email']}"; ?>
                </td>
                <td class="table_td">
                <?php echo "{$info['phone']}"; ?>
                </td>
                <td class="table_td">
                <?php echo "{$info['password']}"; ?>
                </td>

                <td class="table_td">
                <?php echo "<a class='btn' onClick=\" javascript:return confirm('Are you sure to Delete this?'); \" href='delete.php?admin_id={$info['id']}' style='background:red;'>Delete</a>"; ?>
                </td>

                <td class="table_td">
                <?php echo "<a class='btn' href='update_admin.php?admin_id={$info['id']}'>Update</a> "; ?>
                </td>

            </tr>
            <?php } ?>
        </table>
    </div>
    </center>


</body>
</html>