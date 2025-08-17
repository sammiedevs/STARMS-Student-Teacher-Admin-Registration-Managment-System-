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

    $data=mysqli_connect($host,$user,$password,$db);

    $sql="SELECT * FROM admission";

    $result=mysqli_query($data,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Application for Admission</title>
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
    .fr_table{
        padding: 20px; 
        font-size: 17px;
        background: #161041;
        color: #f59d37;
    }
    .blw_table{
        padding: 20px;
        background: white;
        opacity: 0.8;
        font-weight: 500;
    }

    .content center h1{
        margin-top: 150px;
        color: #161041;
    }
    .content{
        margin-bottom: 100px;
        padding-bottom: 200px;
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
        <h1>Application for Admission</h1>

        <div class="mes" style="font-size: 18px; font-weight:700; color:red;">
        <?php

        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
        }

        unset($_SESSION['message']);

        ?>
        </div>

        <table border="1px">
            <tr>
                <th class="fr_table">Name</th>
                <th class="fr_table">Email</th>
                <th class="fr_table">Phone</th>
                <th class="fr_table">Message</th>
                <th class="fr_table">Approve <br> Application</th>
                <th class="fr_table">Delete <br> Application</th>
            </tr>


            <?php

            while($info=$result->fetch_assoc()){

            ?>
            <tr>
                <td class="blw_table">
                    <?php echo "{$info['name']}"; ?>
                </td>
                <td class="blw_table">
                    <?php echo "{$info['email']}"; ?>
                </td>
                <td class="blw_table">
                    <?php echo "{$info['phone']}"; ?>
                </td>
                <td class="blw_table">
                    <?php echo "{$info['message']}"; ?>
                </td>

                <td class="blw_table">
                    <?php echo "<a class='btn' href='approve_admission.php?admission_id={$info['id']}'>Approve</a> "; ?>
                </td>

                <td class="blw_table">
                    <?php echo "<a class='btn' onClick=\" javascript:return confirm('Are you sure to Delete this?'); \" href='delete.php?admission_id={$info['id']}' style='background:red;'>Disapprove</a>"; ?>
                </td>

            </tr>
            <?php
            }
            ?>
        </table>
    </div>
    </center>

</body>
</html>