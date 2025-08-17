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

    $id=$_GET['course_id'];

    $sql="SELECT * FROM courses WHERE course_id='$id'";

    $result=mysqli_query($data,$sql);

    $info=$result->fetch_assoc();

    if (isset($_POST['update'])) {
        $c_code = isset($_POST['course_code']) ? $_POST['course_code'] : $info['course_code'];
        $c_name = isset($_POST['course_name']) ? $_POST['course_name'] : $info['course_name'];
        $c_desc = isset($_POST['description']) ? trim($_POST['description']) : $info['description'];
    
        if (strlen($c_desc) > 255) {
            $error = "Failed to Update. <br>Course Description is too long.";
            $_SESSION['error']=$error;
            header("location: update_course.php?course_id=$id");
            exit;
        }
    
        $c_desc = htmlspecialchars($c_desc);
    
        if ($_FILES['c_img']['error'] == 0) {
            $file = basename($_FILES['c_img']['name']);
            $dst = "./c_img/" . $file;
            $dst_db = "c_img/" . $file;
            move_uploaded_file($_FILES['c_img']['tmp_name'], $dst);
    
            $stmt = mysqli_prepare($data, "UPDATE courses SET course_code=?, course_name=?, description=?, c_img=? WHERE course_id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $c_code, $c_name, $c_desc, $dst_db, $id);
        } else {
            $stmt = mysqli_prepare($data, "UPDATE courses SET course_code=?, course_name=?, description=? WHERE course_id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $c_code, $c_name, $c_desc, $id);
        }
    
        mysqli_stmt_execute($stmt);
    
        if (mysqli_stmt_errno($stmt)) {
            $error = "Failed to update course: " . mysqli_stmt_error($stmt);
        } else {
            $_SESSION['message'] = 'Course Data Updated Successfully.';
            header("location:view_course.php");
            exit();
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
    <title>Course Update Page</title>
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
        <div class="box form-box" style="margin-top: 40px;">
            <header>Update Course</header>
            <form action="#" method="POST" enctype="multipart/form-data">

                <div class="field input">
                    <label for="course_code">Course Code</label>
                    <input type="text" name="course_code" id="c_code" value="<?php echo "{$info['course_code']}"; ?>" autocomplete="off" required>
                </div> 
                <div class="field input">
                    <label for="course_name">Course Name</label>
                    <input type="text" name="course_name" id="course_name" value="<?php echo "{$info['course_name']}"; ?>" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="description">Course Description</label>
                    <textarea name="description" id="description" autocomplete="off" required style="height: 70px; font-size: 16px;"><?php echo isset($info['description']) ? $info['description'] : ''; ?></textarea>
                </div> 
                
                <div class="field_input">
                    <label for="imagee">Course Image</label>
                    <br>
                    <img style="width: 50%; height:50%; margin-bottom:10px;" src="<?php echo "{$info['c_img']}" ?>">
                    <br>
                    <label for="c_img">Update Course Image</label>
                    <input type="file" name="c_img" style="width: 100%; height: 30px; font-size: 18px; margin-bottom:15px;">
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="update" value="Update" required>
                </div>
                <div class="error" style="color:red; font-size:18px; font-weight:700; text-align:center;">
                    <?php
                    if(isset($_SESSION['error'])){
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    }
                    ?>
                </div>
            </form>
        </div>
     </div>
    </div>

</body>
</html>