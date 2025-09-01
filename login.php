<?php
session_start();
$servername = "localhost";
$dbusername = "root"; // your DB username
$dbpassword = "";     // your DB password
$dbname = "rdovtc";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error); // Debugging line
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password (bcrypt)
        if (password_verify($password, $user['password'])) {
            // Save user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['branch'] = $user['Branch_Name'];

            // Redirect based on role
           $role = strtolower($user['role']);

if ($role === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
} elseif ($role === 'executive director' || $role === 'vet coordinator') {
    header("Location: homePage2_AfterLogin.php");
    exit();
} elseif ($role === 'principal/tc') {
    header("Location: homePage1_AfterLogin.php");
    exit();
}
elseif ($user['role'] == 'Principal/TC') {
                // Branch name stored in session for filtering students
                header("Location: homePage1_AfterLogin.php");
                exit();
            } else {
                $_SESSION['login_error'] = "User role not recognized!";
                header("Location: index.php");
                exit();
            }
        } else {
            // Invalid password
            $_SESSION['login_error'] = "Invalid password!";
            header("Location: index.php");
            exit();
        }
    } else {
        // User not found
        $_SESSION['login_error'] = "User not found!";
        header("Location: index.php");
        exit();
    }
} else {
    // Invalid request method
    header("Location: login.php");
    exit();
}
?>
