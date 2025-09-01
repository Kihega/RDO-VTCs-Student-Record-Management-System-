<?php
session_start();

// ---------------------------
// Database connection
// ---------------------------
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "rdovtc";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ---------------------------
// Access control: Principal/TC only
// ---------------------------
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Principal/TC') {
    header("Location: login.php");
    exit();
}

$branch = $_SESSION['branch'];
$username = $_SESSION['username'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Home - VETA Student System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { 
    font-family: Arial, sans-serif; 
    background-color: green; 
    color: white; 
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
.main-header { 
    background-color: #006400; 
    color: white; 
    padding: 10px 20px; 
    text-align: center;
}
.main-header h1 { 
    margin: 0; 
    font-size: 2rem; 
    font-weight: bold;
}
.dashboard { 
    padding: 20px; 
    flex: 1; 
    text-align: center;
}
.footer { 
    background-color: #006400; 
    color: white; 
    text-align: center; 
    padding: 10px; 
    margin-top: auto;
}
.logo {
    height: 100px;
    margin-right: 10px;
}
.btn-custom {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 10px 20px;
    margin: 5px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s, transform 0.2s;
}
.btn-custom:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.6);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-content {
    background-color: #fff;
    border-radius: 8px;
    width: 80%;
    max-width: 900px;
    height: 80%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
    background: #007bff;
    color: white;
    border-radius: 8px 8px 0 0;
}
.modal-header h2 {
    margin: 0;
    font-size: 18px;
}
.close {
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
}
.close:hover { color: red; }
.modal-body {
    flex: 1;
    overflow: hidden;
}
iframe {
    width: 100%;
    height: 100%;
    border: none;
}
body.modal-open {
    overflow: hidden;
}
</style>
</head>
<body>

<!-- HEADER -->
<header class="main-header d-flex justify-content-center align-items-center gap-2">
    <img src="logo1.png" alt="Logo" class="logo">
    <div>
        <h1 class="mb-0">RDO VTC's STUDENT RECORD MANAGEMENT SYSTEM</h1>
        <small>Welcome, <?php echo htmlspecialchars($username); ?> | Principal of <?php echo htmlspecialchars($branch); ?></small>
    </div>
</header>

<!-- DASHBOARD -->
<section class="dashboard container">
    <div class="d-flex flex-wrap gap-2 mb-3 justify-content-center">
        <a href="registerStudent.php" class="btn btn-custom">Register Student</a>
        <button class="btn btn-custom" id="viewStudentsBtn">View Registered Students</button>
         <button class="btn btn-custom" id="removStudentsBtn">Remove Registered Students</button>
        <button class="btn btn-custom" onclick="window.location.href='index.php'">Logout</button>
    </div>
</section>

<!-- Modal -->
<div id="actionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Action</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <iframe id="modalIframe"></iframe>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    &COPY;2025 RDO-VTCs All Rights Reserved.
</footer>

<script>
const modal = document.getElementById("actionModal");
const modalTitle = document.getElementById("modalTitle");
const modalIframe = document.getElementById("modalIframe");
const closeBtn = document.getElementsByClassName("close")[0];

function openModal(title, url) {
    modalTitle.textContent = title;
    modalIframe.src = url;
    modal.style.display = "flex";
    document.body.classList.add("modal-open");
}

document.addEventListener("DOMContentLoaded", () => {
    // View Students button (existing)
    document.getElementById("viewStudentsBtn").addEventListener("click", () => {
        openModal("View Registered Students", "students.php");
    });

    // Remove Students button (new)
    document.getElementById("removStudentsBtn").addEventListener("click", () => {
        openModal("Remove Registered Student", "removeStudents.php");
    });
});

closeBtn.onclick = () => {
    modal.style.display = "none";
    modalIframe.src = "";
    document.body.classList.remove("modal-open");
};

window.onclick = event => {
    if (event.target === modal) {
        modal.style.display = "none";
        modalIframe.src = "";
        document.body.classList.remove("modal-open");
    }
};
</script>

</body>
</html>
