<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database connection setup
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rdovtc";

// DB connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve message if redirected
$message = $_SESSION['popup_message'] ?? '';
$status = $_SESSION['popup_status'] ?? '';
unset($_SESSION['popup_message'], $_SESSION['popup_status']); // Clear after reading

// Collecting form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $branchname = trim($_POST["Branch_Name"]);

    if (!empty($branchname)) {
        // Check if branch already exists
        $check = $conn->prepare("SELECT branch_id FROM branches WHERE branch_name = ?");
        $check->bind_param("s", $branchname);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $_SESSION['popup_message'] = "⚠️ Branch already exists!";
            $_SESSION['popup_status'] = "error";
        } else {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO branches (branch_name) VALUES (?)");
            if (!$stmt) {
                $_SESSION['popup_message'] = "SQL prepare failed: " . $conn->error;
                $_SESSION['popup_status'] = "error";
            } else {
                $stmt->bind_param("s", $branchname);
                if ($stmt->execute()) {
                    $_SESSION['popup_message'] = "✅ Branch created successfully.";
                    $_SESSION['popup_status'] = "success";
                } else {
                    $_SESSION['popup_message'] = "❌ Error during registration: " . $stmt->error;
                    $_SESSION['popup_status'] = "error";
                }
                $stmt->close();
            }
        }
        $check->close();
    } else {
        $_SESSION['popup_message'] = "⚠️ Branch name cannot be empty!";
        $_SESSION['popup_status'] = "error";
    }

    // Redirect after POST to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register Branch</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: sans-serif;
    }

    form {
      background: white;
      box-shadow: 0 0 15px rgba(0, 128, 0, 0.6);
      padding: 20px 30px;
      border-radius: 8px;
      max-width: 400px;
      width: 100%;
      text-align: center;
    }

    input {
      width: 100%;
      padding: 8px;
      margin: 10px 0;
      border-radius: 4px;
      border: 1px solid #ccc;
    }

    h3 {
      margin-bottom: 20px;
      font-size: 18px;
    }

    .footer-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .footer-buttons button {
      flex: 1;
      margin: 0 5px;
      padding: 8px 10px;
      background: black;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .footer-buttons button:hover {
      background: green;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 5px;
      font-weight: bold;
    }

    /* Popup Styles */
    .popup-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    .popup-box {
        background: white;
        padding: 20px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        min-width: 300px;
    }
    .popup-success { color: green; }
    .popup-error { color: red; }
  </style>
</head>

<body>
  <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <h3>REGISTER NEW BRANCH</h3>
    <label for="Branch_Name">Branch Name</label>
    <input type="text" name="Branch_Name" placeholder="e.g VTC-XXXX" required>

    <div class="footer-buttons">
      <button type="submit">Register</button>
    </div>
  </form>

  <!-- Popup Overlay -->
  <div class="popup-overlay" id="popup">
    <div class="popup-box" id="popupBox"></div>
  </div>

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
  
</body>
</html>
