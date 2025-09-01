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

// Fetch branches
$branches = [];
$result = $conn->query("SELECT branch_name FROM branches ORDER BY branch_name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $branches[] = $row['branch_name'];
    }
}
?>
  <meta charset="UTF-8">
  <title>Select Branch</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin-left: auto;
      margin-right: auto;
    }



    /* Modal content */
    .modal-content {
      background-color: #fff;
      margin: auto;
      padding: 20px;
      border-radius: 12px;
      width: 50%;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    select {
      padding: 10px;
      font-size: 16px;
      border-radius: 8px;
    }

    button {
      padding: 10px 20px;
      font-size: 16px;
      background-color: black;
      color: white;
      border: none;
      margin-left: 5px;
      cursor: not-allowed;
      transition: background-color 0.3s ease;
      border-radius: 8px;
    }

    button.enabled {
      background-color: green;
      cursor: pointer;
    }
  </style>



<div class="modal-content">
    <h2>Select Branch Name</h2>
    <label for="branchSelect">Select Branch:</label>
    <select id="branchSelect">
    <option value="">-- Select Branch --</option>
    <?php foreach ($branches as $branch): ?>
        <option value="<?php echo htmlspecialchars($branch); ?>">
            <?php echo htmlspecialchars($branch); ?>
        </option>
    <?php endforeach; ?>
</select>

    <button id="proceedBtn" disabled>Proceed</button>
  </div>
</div>

 <script>
  const select = document.getElementById("branchSelect");
  const button = document.getElementById("proceedBtn");

  select.addEventListener("change", () => {
    if (select.value !== "") {
      button.classList.add("enabled");
      button.disabled = false;
    } else {
      button.classList.remove("enabled");
      button.disabled = true;
    }
  });

  button.addEventListener("click", () => {
    const branch = select.value;
    if (branch) {
      // Redirect to one universal students.php file
      window.location.href = "students.php?branch=" + encodeURIComponent(branch);
    }
  });
</script>



