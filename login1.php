<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet"  href="loginform.css">
</head>
<body>
  
   <form action="/login" method="POST">
   <fieldset>
    
    <br>
     <h3>Please Enter Details</h3>
        <form action="/login" method="POST">
            <label for="email">Username</label>
    <input type="email"  type="text" required placeholder="Please enter your email"><br><br>
   <label > Branch Name</label>
        <select><option >Select Branch Name</option>
        <option>VTC-Mdabulo</option>
        <option>VTC-Ibwanzi</option>
        <option>VTC-Mafinga</option>
        <option>VTC-Kilolo</option>
    </select>

    <label> Password</label><br>
    <input type="password"required placeholder="Enter Valid password"> <br><br>
   <button type="submit"><a href="homePage1_AfterLogin.php"style="text-decoration: none;">Login</a></button>
    <a href="changePassword.php" class="forgot-link"style="text-decoration: none;">Forgot Password?</a>
 
</fieldset>
    </form>

</body>
</html>