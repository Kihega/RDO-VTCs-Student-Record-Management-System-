<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rdovtc";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve popup message
$message = $_SESSION['popup_message'] ?? '';
$status = $_SESSION['popup_status'] ?? '';
unset($_SESSION['popup_message'], $_SESSION['popup_status']);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username    = trim($_POST["username"]);
    $role        = trim($_POST["role"]);
    $branchname  = trim($_POST["Branch_Name"]);
    $phone       = trim($_POST["phone"]);
    $password    = trim($_POST["password"]);

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, role, Branch_Name, phone, password) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $username, $role, $branchname, $phone, $hashed_password);
        if ($stmt->execute()) {
            $_SESSION['popup_message'] = "User Created Successfully.";
            $_SESSION['popup_status'] = "success";
        } else {
            $_SESSION['popup_message'] = "Error: " . $stmt->error;
            $_SESSION['popup_status'] = "error";
        }
        $stmt->close();
    } else {
        $_SESSION['popup_message'] = "SQL prepare failed: " . $conn->error;
        $_SESSION['popup_status'] = "error";
    }

    // Redirect to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Re-hash old passwords for specific roles if plain
$sql = "SELECT id, password FROM users WHERE role IN ('Executive director','VET Coordinator','Admin')";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (!password_get_info($row['password'])['algo']) {
            $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update_stmt->bind_param("si", $hashed, $row['id']);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
} elseif (!$result) {
    echo "<script>alert('Error checking users: " . $conn->error . "');</script>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create User</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background: #f5f5f5;
    }

  .form-container {
  background-color: #fff;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0, 128, 0, 0.6);
  width: 100%;
  max-width: 400px;
  transition: box-shadow 0.4s ease;
}
    fieldset {
      border: none;
      display: flex;
      flex-direction: column;
    }

    label {
      margin-top: 10px;
      font-weight: 500;
    }

    input, select {
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .footer-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }
.form-container:hover {
  box-shadow: 0 0 25px rgba(0, 200, 0, 0.8); /* Stronger glow on hover */
}

 .footer-buttons button {
  padding: 10px;
  width: 48%;
  background: #131516;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s ease, box-shadow 0.3s ease;
}

.footer-buttons button:hover {
  background: #008000;
  box-shadow: 0 0 10px rgba(0, 128, 0, 0.7); /* Green button glow */
}

    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 0.5rem;
      text-align: center;
    }

    #branchContainer {
      display: none;
    }

    .popup-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }

    .popup-box {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .popup-success { color: green; }
    .popup-error { color: red; }
  </style>
</head>
<body>
  <section>
    <div class="form-container">
      <form id="signupForm" method="POST" onsubmit="return validatePasswords()" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <fieldset>
          <h3 style="text-align: center;">Register User</h3>

          <label for="username">Username</label>
          <input type="email" id="username" name="username" placeholder="Enter your email" required>

          <label for="role">Select Role</label>
          <select id="role" name="role" onchange="toggleBranch()" required>
            <option value="">-- Select Role --</option>
            <option value="Executive director">Executive Director</option>
            <option value="VET Coordinator">VET Coordinator</option>
            <option value="Principal/TC">Principal/TC</option>
            <option value="Admin">Admin</option>
          </select>

          <div id="branchContainer">
            <label>Branch Name</label>
            <select name="Branch_Name">
              <option value="">Select Branch Name</option>
              <option value="VTC-Mdabulo">VTC-Mdabulo</option>
              <option value="VTC-Ibwanzi">VTC-Ibwanzi</option>
              <option value="VTC-Mafinga">VTC-Mafinga</option>
              <option value="VTC-Kilolo">VTC-Kilolo</option>
            </select>
          </div>

          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="e.g +255XXXXXXXXX" pattern="[+0-9\s]+" required>

          <label for="password">Enter Password:</label>
          <input type="password" id="password" name="password" required>

          <label for="confirmPassword">Re-enter Password:</label>
          <input type="password" id="confirmPassword" required>

          <div id="errorMessage" class="error"></div>

          <div class="footer-buttons">

            <button type="submit">Register</button>
          </div>
        </fieldset>

        <!-- Popup -->
        <div class="popup-overlay" id="popup">
            <div class="popup-box" id="popupBox"></div>
        </div>
      </form>

      <?php if (!empty($message)): ?>
      <script>
      document.addEventListener("DOMContentLoaded", () => {
          const popup = document.getElementById('popup');
          const popupBox = document.getElementById('popupBox');
          popupBox.textContent = "<?php echo addslashes($message); ?>";
          popupBox.classList.add("popup-<?php echo $status; ?>");
          popup.style.display = "flex";
          popup.addEventListener('click', () => { popup.style.display = "none"; });
      });
      </script>
      <?php endif; ?>
    </div>
  </section>

  <script>
    function validatePasswords() {
      const password = document.getElementById("password").value.trim();
      const confirmPassword = document.getElementById("confirmPassword").value.trim();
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

    function toggleBranch() {
      const role = document.getElementById("role").value;
      const branchDiv = document.getElementById("branchContainer");
      const branchSelect = branchDiv.querySelector("select");

      if (role === "Principal/TC") {
        branchDiv.style.display = "block";
      } else {
        branchDiv.style.display = "none";
        branchSelect.value = "";
      }
    }
  </script>
</body>
</html>
