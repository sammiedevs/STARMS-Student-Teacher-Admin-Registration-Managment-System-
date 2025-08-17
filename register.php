

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Apply for Admission</title>
</head>

<body>
    
<div class="homee">
        <div class="navbar">
            <a href="index.php"><img style="height:80px; width: 100%;" src="image/au-logo.png"></a>
            <ul>
            <li><a href="index.php">Home</a></li>
                <li><a href="">About</a></li>
                <li class="rp" style="text-decoration: none; border-bottom: 2px solid #DAA520; padding: 21.5px;"><a href="register.php">Apply Admission</a></li>
                <li><button onclick="window.location.href='login.php'" type="button" class="lbtn">LOGIN</button></li>
            </ul>
            
            <div class="navbar-icons">
                <img src="image/menu.png">
            </div>

        </div>

        
        <div class="container">
        <div class="box form-box">
            <header>Admission Form</header>
            <form action="data_check.php" method="POST">
                <div class="field input">
                    <label for="name">Name</label>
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
                    <label for="message">Message</label>
                    <textarea style="height: 95px;font-size: 16px;padding: 0 10px;border-radius: 5px;border: 1px solid #ccc;outline: none;" type="textarea" name="message" id="message" autocomplete="off" required></textarea>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" id="submit" name="apply" value="Apply" required>
                </div>
                <center>
                <div class="links">
                    Already sent an application? <br> <a href="#">View Your Application Status Here.</a>
                </div>
                </center>
            </form>
        </div>
     </div>


</body>
</html>