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

    $t_course = [];
    $sql = "SELECT course_name FROM courses";
    $result = mysqli_query($data, $sql);

    if($result){
        while($row = mysqli_fetch_assoc($result)){
            $t_course[] = $row;
        }
    }

    if(isset($_POST['add_teacher'])){
        $username=$_POST['name'];
        $user_email=$_POST['email'];
        $user_phone=$_POST['phone'];
        $user_password=$_POST['password'];
        $usertype="Teacher";
        $user_cc= $_POST['t_course'];

        $check="SELECT * FROM user WHERE name='$username' or email='$user_email'";

        $check_user=mysqli_query($data,$check);

        $row_count=mysqli_num_rows($check_user);

        if($row_count==1){
            echo " <script type='text/javascript'> 
            alert('Username or Email Already Exist. Try Another One.');
            </script>";
        }else{


        $sql="INSERT INTO user(email,name,phone,usertype,password,t_course) VALUES ('$user_email','$username','$user_phone','$usertype','$user_password','$user_cc')";
        
        $result=mysqli_query($data,$sql);

        if($result){
            echo " <script type='text/javascript'> 
            alert('Data Uploaded Successfully!');
            window.location.href = 'view_teacher.php';
            </script>";
        }else{
            echo "Upload Failed";
        }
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
    <title>Add Teacher</title>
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

    include 'admin_sidebar.php';

?>

    <div class="content">
        
        <div class="container">
        <div class="box form-box">
            <header>Add Teacher</header>
            <form action="#" method="POST">
                <div class="field input">
                    <label for="name">Username</label>
                    <input type="text" name="name" id="name" autocomplete="off" required>
                </div> 
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="t_course">Course</label>
                    <select name="t_course" id="t_course" required>
                        <option value="">Select a course to teach</option>
                        <?php foreach ($t_course as $course): ?>
                            <option value="<?php echo htmlspecialchars($course['course_name']); ?>">
                                <?php echo htmlspecialchars($course['course_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="add_teacher" value="Add Teacher" required>
                </div>
            </form>
        </div>
     </div>
    </div>


</body>
</html>