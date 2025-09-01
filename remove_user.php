<?php
// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "rdovtc";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch usernames for dropdown
$users_result = $conn->query("SELECT username FROM users ORDER BY username ASC");
$usernames = $users_result->fetch_all(MYSQLI_ASSOC);

$message = "";
$alertType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');

    if (!empty($email)) {
        $stmt = $conn->prepare("DELETE FROM users WHERE username = ?");
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "✅ User removed successfully.";
                $alertType = "success";
            } else {
                $message = "⚠️ No user found with that email.";
                $alertType = "danger";
            }
        } else {
            $message = "❌ Error removing user: " . $conn->error;
            $alertType = "danger";
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please select a user.";
        $alertType = "danger";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Remove User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background: #f5f7fa;
    }
    form {
      background: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 380px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

  <form id="removeForm" method="POST" action="">
    <h2>Remove User</h2>

    <?php if (!empty($message)): ?>
      <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="mb-3">
      <label for="email" class="form-label">Select Username</label>
      <select id="email" name="email" class="form-select" required>
        <option value="">-- Choose User --</option>
        <?php foreach ($usernames as $u): ?>
          <option value="<?= htmlspecialchars($u['username']); ?>">
            <?= htmlspecialchars($u['username']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="d-grid">
      <!-- Button triggers modal -->
      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal">
        Remove
      </button>
    </div>
  </form>

  <!-- Bootstrap Confirmation Modal -->
  <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Confirm Removal</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to remove this user?</p>
          <p class="fw-bold text-danger" id="selectedUser"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Remove</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show selected user inside modal
    const emailSelect = document.getElementById("email");
    const selectedUserSpan = document.getElementById("selectedUser");

    emailSelect.addEventListener("change", () => {
      selectedUserSpan.textContent = emailSelect.value ? emailSelect.value : "";
    });

    // Handle confirm delete button
    document.getElementById("confirmDeleteBtn").addEventListener("click", () => {
      document.getElementById("removeForm").submit();
    });
  </script>
</body>
</html>
