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

    $stud_course = [];
    $sql = "SELECT course_name FROM courses";
    $result = mysqli_query($data, $sql);

    if($result){
        while($row = mysqli_fetch_assoc($result)){
            $stud_course[] = $row;
        }
    }

    if(isset($_POST['add_student'])){
        $username=$_POST['name'];
        $user_email=$_POST['email'];
        $user_phone=$_POST['phone'];
        $user_password=$_POST['password'];
        $usertype="Student";
        $user_cc= $_POST['stud_course'];

        $check="SELECT * FROM user WHERE name='$username' or email='$user_email'";

        $check_user=mysqli_query($data,$check);

        $row_count=mysqli_num_rows($check_user);

        if($row_count==1){
            echo " <script type='text/javascript'> 
            alert('Username or Email Already Exist. Try Another One.');
            </script>";
        }else{
            $sql="INSERT INTO user(email,name,phone,usertype,password,stud_course) VALUES ('$user_email','$username','$user_phone','$usertype','$user_password','$user_cc')";
            
            $result=mysqli_query($data,$sql);

            if($result){
                echo " <script type='text/javascript'> 
                alert('Data Uploaded Successfully!');
                window.location.href = 'view_student.php';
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
    <title>Add Student</title>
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
        background-image: url(image/navbar-bg.png);
        border: 5px solid #daa520;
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
        
    <div class="container" id="addStudentPopup">
        <div class="box form-box" id="popup">
        <div class="close-button" onclick="closePopUp()">
                <img src="image/back-button.png">
            </div>
            <header>Add Student</header>
            <form action="add-student.php" method="POST">
                <div class="field input">
                    <label for="name">Username</label>
                    <input type="text" name="name" id="name" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="phone">Phone</label>
                    <input type="number" name="phone" id="phone" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="stud_course">Course</label>
                    <select name="stud_course" id="stud_course" required>
                        <option value="">Select a course</option>
                        <?php foreach ($stud_course as $course): ?>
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
                    <input type="submit" class="btn" id="submit" name="add_student" value="Add Student" required>
                </div>
            </form>
        </div>
     </div>
</div>


</body>
</html>