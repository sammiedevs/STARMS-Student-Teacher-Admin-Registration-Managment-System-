<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>About Us</title>
</head>
<style>
    ul{
    flex: 1;
    text-align: right;
}

ul li{
    display: inline-block;
    list-style: none;
    margin: 0 1.5rem;
    font-size: 17px;
}

ul li a{
    text-decoration: none;
    color: white;
    padding: 0 0.3rem;
    position: relative;
    transition: color 0.25s;
}

ul li a::after{
    position: absolute;
    content: '';
    inset: 0;
    background: #F8C019;
    scale: 1 0;
    z-index: -1;
    transition: 0.45s;
    border-radius: 0.6rem;
}

ul li a:hover{
    color: #212D61;
    font-weight: 700;
}

ul li a:hover::after{
    scale: 1 1;
}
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

.container{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 100;
}

#popup{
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

.close-button img{
    position: absolute;
    right: 0;
    margin: 10px 30px;
    cursor: pointer;
    font-size: 25px;
    transform: transform 0.3s;
    cursor: pointer;
    width: 40px;
    height: 40px;
    margin-top: -5px;
    }

.close-button img:hover {
    opacity: 0.9;
}




</style>

<body>
    
    <div class="homee">
        <div class="navbar">
            <a href="index.php"><img style="height:50px; width: 100%;" src="image/au-white.png"></a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li class="rp" style="text-decoration: none; border-bottom: 2px solid #DAA520; padding: 21.5px;"><a href="about.php">About</a></li>
                <li><a href="#" onclick="openAdmission(); return false;">Apply Admission</a></li>
                <li><button type="button" class="lbtn" id="popup-button">LOGIN</button></li>
            </ul>
            
            <div class="navbar-icons">
                <img src="image/menu.png">
            </div>
        </div>

        <section class="about">
            <div class="main">
                <img src="image/au-mid.jpg">
                <div class="about-text">
                    <h1>About Us</h1>
                    <h5><span>PHINMA</span> Araullo University</h5>
                    <p>PHINMA AU provides quality education at affordable rates and offers scholarships in order to give more students the chance to expand their horizons for their future. We provide guidance to each and every student, developing their necessary knowledge and skills and forming their character and spirit every step of the way. Through our student-centric and communal mentorship approach, we ensure that they work hard and succeed in all their endeavors in their academic journey. In PHINMA AU, we make sure that no student is left behind.</p>
                </div>
            </div>
        </section>

    <footer class="footer-distributed">
        <div class="footer-left">
            <img src="image/au-white.png" style="width:350px; height:auto;">

            <p class="footer-links">
                <a href="index.php">Home</a>
                |
                <a href="about.php">About</a>
                |
                <a href="#">Contact</a>
                |
                <a href="#">Blog</a>
            </p>

            <p class="footer-company-name">Copyright © 2024 PHINMA Araullo University. All rights reserved.</p>
        </div>

        <div class="footer-center">
            <div>
                <i class="fa fa-map-marker-alt"></i>
                <p>Maharlika Highway, Barangay Bitas,<br> Cabanatuan City, 3100, Nueva Ecija</p>
            </div>

            <div>
                <i class="fa fa-phone"></i>
                <p>+63 915-769-0106</p>
            </div>

            <div>
                <i class="fa fa-envelope"></i>
                <p><a href="">info.au@phinmaed.com</a></p>
            </div>
        </div>

        <div class="footer-right">
            <p class="footer-company-about">
                <span>About PHINMA Education</span>
                For more than a decade, <strong>PHINMA</strong> built its reputation on transforming existing educational institutions to better serve Filipino students. PHINMA Education begins this process by strategically selecting a school from a key growth area and thoroughly transforming its academics, operations, and student community in order to ensure success for Filipino youth coming from low-income families.
            </p>
            <div class="footer-icons">
                <a href="https://www.facebook.com/phinmaau/"><i class="fab fa-facebook-square"></i></a>
                <a href="https://x.com/phinmaau?mx=2"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/phinmaau/"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/user/phinmaed"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </footer>



<!-------------- POPUPS --------------------------------------------------------------->
    <div class="container" id="login-popup">
        <div class="box form-box" id="popup">
            <div class="close-button">
                <img src="image/back-button.png">
            </div>
            <header>Login</header>
            <form action="login_check.php" method="POST">
                <div class="option">
                    <p>Are you a Student, Teacher, or Admin?</p>
                    <select name="usertype" id="usertype">
                        <option name="student" id="student" value="student">Student</option>
                        <option name="teacher" id="teacher" value="teacher">Teacher</option>
                        <option name="admin" id="admin" value="admin">Admin</option>
                    </select>
                </div>
                
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" autocomplete="off" required>
                </div> 

                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>
                <div class="links">
                    Don't have account? <a href="">Enroll Now</a>
                </div>
            </form>
        </div>
     </div>

     <div class="container" id="admission-popup">
        <div class="box form-box" id="popup">
        <div class="close-button" onclick="closePopup()">
                <img src="image/back-button.png">
            </div>
            <header>Admission Form</header>
            <form action="data_check.php" method="POST">
                <div class="field input">
                    <label for="name">Name</label>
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
                    <label for="message">Message</label>
                    <textarea style="height: 95px;font-size: 16px;padding: 0 10px;border-radius: 5px;border: 1px solid #ccc;outline: none;" type="textarea" name="message" id="message" autocomplete="off" required></textarea>
                </div>
                
                <div class="field">
                    <button type="submit" class="btn" id="submit" name="apply">Apply</button>
                </div>
                
                <center>
                <div class="links">
                    Already sent an application? <br> <a href="#">View Your Application Status Here.</a>
                </div>
                </center>
            </form>
        </div>
     </div>

     <div class="container" id="enroll-popup">
        <div class="box form-box" id="popup">
        <div class="close-button" onclick="closePopup()">
                <img src="image/back-button.png">
            </div>
            <header>Enrollment Form</header>
            <form action="enroll.php" method="POST">
                <div class="field input">
                    <label for="name">Name</label>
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
                    <label for="course">Course</label>
                    <select name="course" id="course" required>
                        <option value="">Select a course</option>
                        <?php foreach ($course as $e_course): ?>
                            <option value="<?php echo htmlspecialchars($e_course['course_name']); ?>">
                                <?php echo htmlspecialchars($e_course['course_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="enroll" value="Enroll" required>
                </div>
                
                <center>
                <div class="links">
                    Already sent an application? <br> <a href="#">View Your Enrollment Status Here.</a>
                </div>
                </center>
            </form>
        </div>
     </div>


     <script src="script.js"></script>

</body>
</html>