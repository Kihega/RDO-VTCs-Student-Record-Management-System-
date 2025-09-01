<?php
// If it's an AJAX POST request, handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['newPassword'])) {
    header('Content-Type: application/json');

    // Database connection
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "rdovtc";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        echo json_encode(["status" => "error", "message" => "Database connection failed."]);
        exit;
    }

    $email = trim($_POST['email']);
    $newPassword = $_POST['newPassword'];

    // Validate inputs
    if (empty($email) || empty($newPassword)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "User not found."]);
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

    // Update password
    $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $updateStmt->bind_param("ss", $hashedPassword, $email);

    if ($updateStmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Password updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update password."]);
    }

    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Change Password</title>
<style>
  body { font-family: Arial, sans-serif; background: #f4f7f6; padding: 2rem; }
  .form-box { max-width: 400px; margin: auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
  label { display: block; margin-top: 1rem; }
  input { width: 100%; padding: 0.6rem; margin-top: 0.3rem; border: 1px solid #ccc; border-radius: 5px; }
  button { margin-top: 1.5rem; width: 100px; padding: 0.8rem; background-color: #007BFF; color: white; border: none; border-radius: 50px; font-size: 1rem; cursor: pointer; display: inline-block; text-align: center; }
  button:hover { background-color: #11e35e; }
  #strengthMeter { height: 8px; background: #ccc; border-radius: 4px; margin-top: 5px; }
  #strengthBar { height: 100%; width: 0%; border-radius: 4px; }
</style>
</head>
<body>

<div class="form-box">
  <form id="resetForm">
    <label for="email">Username</label>
    <input type="email" id="email" name="email" required placeholder="email@example.com">

    <label for="newPassword">New Password</label>
    <input type="password" id="newPassword" name="newPassword" required>
    <div id="strengthMeter"><div id="strengthBar"></div></div>
    <small id="strengthText"></small>

    <label for="confirmPassword">Confirm Password</label>
    <input type="password" id="confirmPassword" required>

    <button type="submit">Submit</button>
  </form>
</div>

<!-- Modal -->
<div id="popupModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
  <div style="background:white; padding:1.5rem; border-radius:10px; max-width:300px; margin: 20% auto; text-align:center; position:relative;">
    <span id="popupMessage" style="display:block; margin-bottom:1rem;"></span>
    <button id="popupClose" style="padding:0.5rem 1rem; border:none; border-radius:5px; background:#007BFF; color:white; cursor:pointer;">OK</button>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const form = document.getElementById("resetForm");
  const newPasswordInput = document.getElementById("newPassword");
  const confirmPasswordInput = document.getElementById("confirmPassword");
  const strengthBar = document.getElementById("strengthBar");
  const strengthText = document.getElementById("strengthText");

  // Modal elements
  const popupModal = document.getElementById("popupModal");
  const popupMessage = document.getElementById("popupMessage");
  const popupClose = document.getElementById("popupClose");

  // Close modal on OK click
  popupClose.addEventListener("click", () => {
    popupModal.style.display = "none";
  });

  // Password strength meter
  newPasswordInput.addEventListener("input", function() {
    const val = newPasswordInput.value;
    let strength = 0;
    if (val.length >= 6) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;

    const colors = ["red", "orange", "yellow", "green"];
    const texts = ["Weak", "Fair", "Good", "Strong"];

    strengthBar.style.width = (strength * 25) + "%";
    strengthBar.style.background = colors[strength - 1] || "transparent";
    strengthText.textContent = texts[strength - 1] || "";
  });

  // Form submit handler
  form.addEventListener("submit", function(e) {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const newPassword = newPasswordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    // Client-side validation
    if (newPassword !== confirmPassword) {
      popupMessage.textContent = "Passwords do not match!";
      popupMessage.style.color = "green"; // green for all popup messages
      popupModal.style.display = "block";
      return;
    }

    if (newPassword.length < 6) {
      popupMessage.textContent = "Password must be at least 6 characters.";
      popupMessage.style.color = "green";
      popupModal.style.display = "block";
      return;
    }

    // AJAX submission
    fetch(window.location.href, {
      method: "POST",
      body: new FormData(form)
    })
    .then(res => res.json())
    .then(data => {
      popupMessage.textContent = data.message;
      popupMessage.style.color = "green"; // <-- all messages in green
      popupModal.style.display = "block";

      if (data.status === "success") {
        form.reset();
        strengthBar.style.width = "0%";
        strengthText.textContent = "";
      }
    })
    .catch(() => {
      popupMessage.textContent = "An error occurred. Please try again.";
      popupMessage.style.color = "green";
      popupModal.style.display = "block";
    });
  });
});
</script>

</body>
</html>
