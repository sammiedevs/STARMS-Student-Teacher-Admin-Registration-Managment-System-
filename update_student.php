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

    $id=$_GET['student_id'];

    $sql="SELECT * FROM user WHERE id='$id'";

    $result=mysqli_query($data,$sql);

    $info=$result->fetch_assoc();

    if(isset($_POST['update'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $password=$_POST['password'];
        $user_cc= $_POST['stud_course'];

        $query="UPDATE user SET name='$name', email='$email', phone='$phone', password='$password'";

        if(!empty($user_cc)){
            $query .= ", stud_course='$user_cc'";
        }

        $query .= "WHERE id='$id'";

        $result2=mysqli_query($data,$query);

        if($result2){
            $_SESSION['message']='Student Data Updated Successfully.';
            header("location:view_student.php");
        }else{
            echo $_SESSION['message']='Update Failed: ' . mysqli_error($data);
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
    <title>Student Update Page</title>
</head>

<style>
     body{
        background: #F0EAD6;
    }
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
</style>

<body>
    
<?php

include 'admin_sidebar.php';

?>

    <div class="content">
        
        <div class="container">
        <div class="box form-box">
            <header>Update Student</header>
            <form action="#" method="POST">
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
                    <select name="stud_course" id="stud_course" autocomplete="off" required>
                        <option value="<?php echo "{$info['stud_course']}"; ?>"><?php echo "{$info['stud_course']}"; ?></option>
                        <?php foreach ($stud_course as $course): ?>
                            <option value="<?php echo htmlspecialchars($course['course_name']); ?>">
                                <?php echo htmlspecialchars($course['course_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="text" name="password" id="password" value="<?php echo "{$info['password']}"; ?>" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="update" value="Update" required>
                </div>
            </form>
        </div>
     </div>
    </div>

</body>
</html>