<?php

    error_reporting(0);
    session_start();
    session_destroy();

    if($_SESSION['message']){
        $message=$_SESSION['message'];

        echo "<script type='text/javascript'>

        alert('$message');

        </script>";
    }

    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "regms";

    $data=mysqli_connect($host,$user,$password,$db);

    $sql="SELECT * FROM courses";

    $result=mysqli_query($data,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Registration Management System</title>
</head>
<style>
    .courses {
  text-align: center;
  margin-top: 20px;
}

.courses h1 {
  font-size: 2.5em;
  font-weight: bold;
  margin-top: 150px;
}

.cont {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 0 50px 0;
}

.row {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  width: 100%;
  margin: 0 auto;
}

.col {
  width: 30%;
  margin-bottom: 20px;
}

.col img {
  width: 100%;
  height: auto;
}

.col h3 {
  font-size: 1.5em;
  font-weight: bold;
  margin-bottom: 10px;
}

.col h5 {
  font-size: 1em;
  margin-bottom: 20px;
}
.col .c_desc{
    background: #c1e1c1;
    border-radius: 10px;
    padding: 10px 20px 10px;
}
.col .c_desc p{
    font-size: 16px;
    font-weight: 500px;
    text-align: justify;
}
.col .c_desc h4{
    font-size: 20px;
}


</style>

<body>
    
    <div class="homee">
        <div class="navbar">
            <a href="index.php"><img style="height:80px; width: 100%;" src="image/au-logo.png"></a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="">About</a></li>
                <li><a href="register.php">Apply Admission</a></li>
                <li><button onclick="window.location.href='login.php'" type="button" class="lbtn">LOGIN</button></li>
            </ul>
            
            <div class="navbar-icons">
                <img src="image/menu.png">
            </div>

        </div>

        <div class="banner">
            <div class="left-column" style="margin-left: -30px;">
                <div class="search-box">
                    <img src="image/search.png" hidden>
                    <input type="text" hidden>
                </div>
                <img src="image/Araullo_University_logo.webp" alt="">
                <h1><img src="image/au-logo.png" style="width: auto; height:150px; margin-right:10px; margin-left: -15px; margin-bottom: -30px;"></h1>
                <h3 style="color: #E49B0F;">To make the lives Better through Education!</h3>
                <p>We provide a balanced curriculum that fosters academics, arts, and critical thinking, supported by dedicated staff. Our commitment to community is reflected in regular events that unite students and families.</p>
                <div class="btnn">
                    <button type="button" class="primary-btn">Enroll Now</button>
                    <button type="button">Learn More</button>
                </div>
                
            </div>
            <div class="right-column">
                <img src="image/au-front.png">
            </div>
        </div>

    </div>

    <div class="courses">
        <center>
            <h1><span>Courses</span> Available</h1>
        </center>

        <div class="cont">
            <div class="row">

                <?php 
                
                while($info=$result->fetch_assoc()){
                
                ?>

                <div class="col">
                    <img class="course" src="<?php echo "{$info['c_img']}" ?>">
                    <div class="c_desc">
                        <h4><?php echo "{$info['course_name']}" ?></h4>
                        <p><?php echo "{$info['description']}" ?></p>
                    </div>
                </div>

                <?php } ?>

            </div>
        </div>
    </div>

    <footer>
            <h4>All @Copyright Reserved by Trixie Motil</h4>
    </footer>

</body>
</html>