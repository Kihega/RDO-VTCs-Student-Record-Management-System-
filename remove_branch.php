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

// Fetch branch list for dropdown (latest branches only, duplicates removed)
$branches_result = $conn->query("
    SELECT branch_id, branch_name 
    FROM branches 
    GROUP BY branch_name
    ORDER BY branch_id DESC
");
$branches = $branches_result->fetch_all(MYSQLI_ASSOC);

$message = "";
$alertType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $branch_id = intval($_POST['branch_id'] ?? 0);

    if ($branch_id > 0) {
        // Delete branch (cascade will remove related branch_courses)
        $stmt = $conn->prepare("DELETE FROM branches WHERE branch_id = ?");
        $stmt->bind_param("i", $branch_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "✅ Branch and all related courses removed successfully.";
                $alertType = "success";
            } else {
                $message = "⚠️ No branch found with that ID.";
                $alertType = "danger";
            }
        } else {
            $message = "❌ Error removing branch: " . $conn->error;
            $alertType = "danger";
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please select a branch.";
        $alertType = "danger";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Remove Branch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">

  <form id="removeForm" method="POST" class="p-4 bg-white rounded shadow" style="width: 100%; max-width: 400px;">
    <h2 class="text-center mb-4">Remove Branch</h2>

    <?php if (!empty($message)): ?>
      <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="mb-3">
      <label for="branch_id" class="form-label">Select Branch</label>
      <select id="branch_id" name="branch_id" class="form-select" required>
        <option value="">-- Choose Branch --</option>
        <?php foreach ($branches as $b): ?>
          <option value="<?= $b['branch_id']; ?>"><?= htmlspecialchars($b['branch_name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="d-grid">
      <!-- Button triggers confirmation modal -->
      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal">Remove</button>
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
          <p>Are you sure you want to remove this branch and all related courses?</p>
          <p class="fw-bold text-danger" id="selectedBranch"></p>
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
    const branchSelect = document.getElementById("branch_id");
    const selectedBranchSpan = document.getElementById("selectedBranch");

    branchSelect.addEventListener("change", () => {
      const selected = branchSelect.options[branchSelect.selectedIndex].text;
      selectedBranchSpan.textContent = selected ? selected : "";
    });

    document.getElementById("confirmDeleteBtn").addEventListener("click", () => {
      document.getElementById("removeForm").submit();
    });
  </script>

</body>
</html>
