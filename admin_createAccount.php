<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: 'Roboto', sans-serif;
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .login-container {
      background-color: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      max-width: 90%;
      width: 400px;
    }

    fieldset {
      border: none;
      display: flex;
      flex-direction: column;
    }

    h3 {
      text-align: center;
      margin-bottom: 1rem;
      color: #333;
    }

    label {
      margin-top: 1rem;
      margin-bottom: 0.3rem;
      font-weight: 500;
      color: #444;
    }

    input {
      padding: 0.6rem;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 100%;
      font-size: 1rem;
    }

    .footer-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 1.5rem;
    }

    button {
      padding: 0.6rem 1rem;
      border: none;
      border-radius: 5px;
      background-color: #09090aff;
      color: white;
      cursor: pointer;
      font-weight: bold;
      width: 48%;
      
    }

    .link-btn a {
      color: white;
      text-decoration: none;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 0.5rem;
      text-align: center;
    }
  </style>
</head>
<body>
  <section>
    <div class="login-container">
      <form id="signupForm" onsubmit="return validatePasswords()">
        <fieldset>
          <h3>Please Enter Details</h3>
          
          <label for="email">Username</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required>
          
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <label for="telephonenumber">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="e.g +255XXXXXXXXX" pattern="[+0-9\s]+" required>
          
          <label for="password">Enter Password:</label>
          <input type="password" id="password" required />

          <label for="confirmPassword">Re-enter Password:</label>
          <input type="password" id="confirmPassword" required />

          <div id="errorMessage" class="error"></div>

          <div class="footer-buttons">
            
            <button class="submit-btn" type="submit">Register</button>
          </div>
        </fieldset>
      </form>
    </div>
  </section>

  <script>
    function validatePasswords() {
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirmPassword").value;
      const errorDiv = document.getElementById("errorMessage");

      if (password !== confirmPassword) {
        errorDiv.textContent = "Passwords do not match!";
        return false;
      }

      if (password.length < 6) {
        errorDiv.textContent = "Password must be at least 6 characters long.";
        return false;
      }
          errorDiv.textContent = "";
      return true;
    }
  </script>
</body>
</html>
