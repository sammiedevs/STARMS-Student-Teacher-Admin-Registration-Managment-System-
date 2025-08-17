<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylee.css">
    <title>Error</title>
</head>
<style>
    header{
        color: red;
    }

    .box{
    background: #fdfdfd;
    display: flex;
    flex-direction: column;
    padding: 25px 25px;
    border-radius: 20px;
    box-shadow: 0 0 128px 0 rgba(0, 0, 0, 0, 1),
                0 32px 64px -48px rgba(0, 0, 0, 0.5);
    }
    .form-box{
        width: 650px;
        margin: 0px 10px;
    }
    .field a .btn{
        width: 100%;
    }
    
    
</style>
<body>
<div class="container">
        <div class="box form-box">
            <header>Email or Password Do Not Match!</header>
            
                <div class="field">
                    <a href="login.php">
                    <input type="submit" class="btn" name="submit" value="Try Again" required>
                    </a>
                </div>
                <div class="links">
                    Forgot Email or Password? <a href="forgot.php">Click Here.</a>
                </div>
            
        </div>
     </div>
</body>
</html>