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

    if(isset($_POST['add_course'])){
        $c_code = isset($_POST['course_code']) ? $_POST['course_code'] : '';
        $c_name = isset($_POST['course_name']) ? $_POST['course_name'] : '';
        $c_desc = isset($_POST['description']) ? $_POST['description'] : '';
        $filename = basename($_FILES['c_img']['name']);
        $dst = "./c_img/" . $filename;
        $dst_db = "c_img/" . $filename;

        if (!move_uploaded_file($_FILES['c_img']['tmp_name'], $dst)) {
            echo "Error uploading file: " . $_FILES['c_img']['error'];
            exit;
        }

        $check="SELECT * FROM courses WHERE course_name='$c_name' or course_code='$c_code'";

        $check_user=mysqli_query($data,$check);

        $row_count=mysqli_num_rows($check_user);

        if($row_count==1){
            echo " <script type='text/javascript'> 
            alert('Course Already Exist. Try Another One.');
            </script>";
        }else{


        $sql="INSERT INTO courses(course_code, course_name, description, c_img) VALUES ('$c_code','$c_name','$c_desc', '$dst_db')";
        
        $result=mysqli_query($data,$sql);

        if($result){
            echo " <script type='text/javascript'> 
            alert('Data Uploaded Successfully!');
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
    <title>Add Course</title>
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
            <header>Add Course</header>
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="field input">
                    <label for="course_code">Course Code</label>
                    <input type="text" name="course_code" id="course_code" autocomplete="off" required>
                </div> 
                <div class="field input">
                    <label for="course_name">Course Name</label>
                    <input type="text" name="course_name" id="course_name" autocomplete="off" required>
                </div> 
                <div class="field input">
                    <label for="description">Course Description</label>
                    <textarea name="description" id="description" style="height: 70px; font-size: 16px;" autocomplete="off" required></textarea>
                </div> 
                <div class="field_input">
                    <label for="c_img">Course Image</label>
                    <br>
                    <input type="file" name="c_img" class="file-input" accept="image/*" style="width: 100%; height: 30px; font-size: 18px; margin-bottom:15px;">
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="add_course" value="Add Course" required>
                </div>
            </form>
        </div>
     </div>
    </div>


</body>
</html>