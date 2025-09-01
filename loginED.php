<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login form</title>
    <link rel="stylesheet" href="loginform.css">
</head>

<body style="background-color:none;">
    <section>
    <div class="login-container">
        <form action="/login" method="POST">
            <fieldset>
    <br>
     <h3>Please Enter Details</h3>
           
            <label for="email">Username</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            
            <button type="submit"style="text-decoration: none;"><a href="homePage2_Afterlogin.php">Login</a></button>
             <a href="changePassword.php" class="forgot-link"style="text-decoration: none;">Forgot Password?</a>
            
            

            
            
        </form>
    </div>
    </section>
</body>
</html>
