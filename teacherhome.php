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

    $data = new mysqli($host, $user, $password, $db);

    $sql=mysqli_query($data,"SELECT * FROM user WHERE email='".$_SESSION['email']."'");

    while($result = mysqli_fetch_assoc($sql)){
        $Dname=$result['name'];
    }

    $course = $_SESSION['t_course'];

    $sql="SELECT subj1, subj2, subj3 FROM courses WHERE course_name='$course'";

    $result=mysqli_query($data,$sql);

    $sql2="SELECT tuition FROM courses WHERE course_name='$course'";

    $result2=mysqli_query($data,$sql2);

    $info=$result->fetch_assoc();
    $info2=$result2->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Teacher Dashboard</title>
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
        margin-top: 30px;
    }
    .main-top{
        display: flex;
        width: 100%;
    }
    .main-top i{
        position: absolute;
        right: 0;
        margin: 10px 30px;
        color: #212D61;
        cursor: pointer;
        font-size: 25px;
        transform: transform 0.3s;
    }

    i:hover{
        opacity: 0.9;
        color: #f59d37;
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
        height: auto;
        padding: 15px;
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
        width: 100%;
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

    .popup-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    }

    .popup {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #fff;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .close-button {
    background-color: #f59d37;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    }

    .close-button:hover {
    background-color: #f59d37;
    }

    .popup p{
        font-size: 18px;
        margin-bottom: 10px;
        color: red;
    }

    .popup h3{
        font-weight: 500;
    }

    .popup h2{
        font-size: 30px;
        color: #161041;
    }

</style>

<body>
    
<div class="containerr">
    
<?php

include 'teacher_sidebar.php';

?>

    <section class="main">
        <div class="main-top">
            
            <h1>Tasks and Classes</h1>
            <i class="fas fa-user-cog" onclick="location.href='teacher_update_profile.php'"></i>
            
        </div>
        
        <div class="main-tasks">
            <div class="card">
                <i class="fas fa-user-graduate"></i>
                <h3>My Students</h3>
                <p>View your Student List.</p>
                <button onclick="location.href='stud_list.php'">View All</button>
            </div>

            <div class="card">
                <i class="fas fa-laptop"></i>
                <h3>Working Hours</h3>
                <p>View your working hour progress.</p>
                <button id="popup-button">View All</button>
            </div>

            <div class="card">
                <i class="fas fa-wallet"></i>
                <h3>Assign Tasks</h3>
                <p>Add tasks to your students.</p>
                <button onclick="location.href='assign_task.php'">View All</button>
            </div>

            <div class="card">
                <i class="fas fa-book"></i>
                <h3>Assign Grades</h3>
                <p>Add grade to your students.</p>
                <button onclick="location.href='subj_to_grade.php'">View All</button>
            </div>

        </div>

        <section class="main-class">
            <h1>My Schedule</h1>
            <div class="class-box">
                <ul>
                    <li class="active">Monday</li>
                    <li>Tuesday</li>
                    <li>Wednesday</li>
                    <li>Thursday</li>
                    <li>Friday</li>
                    <li>Saturday</li>
                </ul>
                <div class="class">
                    <div class="box">

                        <td></td><span style="color:#f59d37; margin-bottom:20px; font-weight:700; font-size:25px; margin-left:20px;">Subject</span></td>

                        <td></td><span style="color:#f59d37; margin-bottom:30px; font-weight:700; font-size:25px; right: 67%; position:absolute; ">Time</span></td>
                        <br>
                        
                        
                        
                        <td><span style="color:#161041; font-weight:700; font-size:20px;margin-left:20px;">Section 1 (BSIT2-South 1) ------------</span> <span style="right: 60.5%; position:absolute; font-size:18px;">7:00AM to 8:30AM</span></td><br>

                        <td><span style="color:#161041; font-weight:700; font-size:20px;margin-left:20px;">Section 2 (BSIT2-South 2) ------------</span> <span style="right: 60%; position:absolute; font-size:18px;">8:30AM to 10:00AM</span></td><br>

                        <td><span style="color:#161041; font-weight:700; font-size:20px;margin-left:20px;">Section 3 (BSIT2-South 3) ------------</span> <span style="right: 60%; position:absolute; font-size:18px;">10:00AM to 11:30AM</span></td><br>
                    </div>
                </div>
            </div>

            <br>
            <h3>My Subjects</h3>
            <div class="class-box">
                <h3><?php echo htmlspecialchars($info['subj1']); ?></h3>
            </div>

            <div class="class-box">
                <h3><?php echo htmlspecialchars($info['subj2']); ?></h3>
            </div>

            <div class="class-box">
                <h3><?php echo htmlspecialchars($info['subj3']); ?></h3>
            </div>
        </section>
    </section>

</div>





<!-- Popup for Tuition -->
<div id="popup-container-tuition" class="popup-container">
  <div id="popup-tuition" class="popup">
    <div class="tuition">
      <h2>Working Hours</h2>
      <h3>Your progress today is at:</h3>
      <p> 64%</p>
      <button class="close-button">Close</button>
    </div>
  </div>
</div>




<script>
    const popupButtonTuition = document.getElementById('popup-button');
    const popupContainerTuition = document.getElementById('popup-container-tuition');
    const closeButtonTuition = document.querySelector('#popup-container-tuition .close-button');

    popupButtonTuition.addEventListener('click', () => {
    popupContainerTuition.style.display = 'block';
    });
    closeButtonTuition.addEventListener('click', () => {
    popupContainerTuition.style.display = 'none';
    });

  </script>

</body>
</html>