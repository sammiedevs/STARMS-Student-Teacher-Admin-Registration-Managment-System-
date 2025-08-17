<?php

session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data=mysqli_connect($host,$user,$password,$db);

$course = [];
$sql = "SELECT course_name FROM courses";
$result = mysqli_query($data, $sql);

    if($result){
        while($row = mysqli_fetch_assoc($result)){
            $course[] = $row;
        }
    }

    if(isset($_POST['enroll'])){
        $username=$_POST['name'];
        $user_email=$_POST['email'];
        $user_phone=$_POST['phone'];
        $user_cc= $_POST['course'];
        $usertype = "Student";
        $user_status = "Pending";

        $check="SELECT * FROM user WHERE name='$username' or email='$user_email'";

        $check_user=mysqli_query($data,$check);

        $row_count=mysqli_num_rows($check_user);

        if($row_count==1){
            echo " <script type='text/javascript'> 
            alert('Username or Email Already Exist. Try Another One.');
            </script>";
        }else{
            $sql="INSERT INTO user (email,name,phone,stud_course,usertype,status) VALUES ('$user_email','$username','$user_phone','$user_cc','$usertype','$user_status')";
            
            $result=mysqli_query($data,$sql);

            if($result){
                echo " <script type='text/javascript'> 
                alert('Data Uploaded Successfully!');
                window.location.href = 'index.php';
                </script>";
            }else{
                echo "Upload Failed";
            }
        }
    }

?>