<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Login</title>
</head>

<body>
    <div class="homee">
        <div class="navbar">
                <a href="index.php"><img style="height:80px; width: 100%;" src="image/au-logo.png"></a>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="">About</a></li>
                    <li><a href="register.php">Apply Admission</a></li>
                    <li><button onclick="window.location.href='enroll.php'" type="button" class="lbtn">Enroll</button></li>
                </ul>
                
                <div class="navbar-icons">
                    <img src="image/menu.png">
                </div>

            </div>
    </div>
<div class="container">
        <div class="box form-box">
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
</body>
</html>