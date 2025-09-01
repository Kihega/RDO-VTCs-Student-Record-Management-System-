<?php
session_start();
$host="localhost"; 
$user="root"; 
$pass=""; 
$db="rdovtc";
$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error) {
    die("Database connection failed: ".$conn->connect_error);
}

// Get current user's branch from session
$currentBranch = $_SESSION['branch'] ?? '';

$response = ['type'=>'','text'=>''];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $regNo = $_POST['regNo'] ?? '';
    $firstName = $_POST['firstName'] ?? '';
    $middleName = $_POST['middleName'] ?? '';
    $surname = $_POST['surname'] ?? '';

    if(empty($regNo) || empty($firstName) || empty($surname)){
        $response = ['type'=>'error','text'=>'Please enter Registration Number, First Name, and Surname.'];
    } else {
        // Check if student exists
        $stmt = $conn->prepare("SELECT Branch_Name FROM student WHERE Registration_Number=? AND First_Name=? AND Middle_Name=? AND Surname=?");
        $stmt->bind_param("ssss", $regNo, $firstName, $middleName, $surname);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $student = $result->fetch_assoc();
            $studentBranch = $student['Branch_Name'];

            // Check if student's branch matches current user's branch
            if($studentBranch !== $currentBranch){
                $response = ['type'=>'error','text'=>"Student $firstName $middleName $surname is not registered at your branch ($currentBranch)."];
            } else {
                // Branch matches, proceed to delete
                $delStmt = $conn->prepare("DELETE FROM student WHERE Registration_Number=? AND First_Name=? AND Middle_Name=? AND Surname=?");
                $delStmt->bind_param("ssss", $regNo, $firstName, $middleName, $surname);
                $delStmt->execute();

                if($delStmt->affected_rows > 0){
                    $response = ['type'=>'success','text'=>"Student $firstName $middleName $surname with Registration Number $regNo has been removed successfully."];
                } else {
                    $response = ['type'=>'error','text'=>"Failed to remove student."];
                }
                $delStmt->close();
            }
        } else {
            $response = ['type'=>'error','text'=>"No student found matching the provided name and registration number."];
        }

        $stmt->close();
    }

    $conn->close();
    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Remove Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{font-family:Arial,sans-serif;background:#f0f4f8;padding:20px;}
form{background:#fff;padding:20px;border-radius:15px;max-width:500px;margin:auto;box-shadow:0 0 15px rgba(0,128,0,0.4);}
label{display:block;margin-top:12px;}
input{width:100%;padding:10px;margin-top:5px;border-radius:12px;border:1px solid #ccc;}
button{width:100%;padding:10px;background-color:black;color:white;border:none;border-radius:12px;cursor:pointer;margin-top:15px;}
button:hover{background-color:green;}

/* Message popup */
.message-popup {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2000;
  display: none;
  justify-content: center;
  align-items: center;
}
.message-popup-content {
  background-color:white;
  color:green;
  padding:20px 25px;
  border-radius:10px;
  min-width:250px;
  max-width:400px;
  text-align:center;
  box-shadow:0 4px 15px rgba(0,0,0,0.4);
  opacity:1;
  transition: opacity 0.5s ease, transform 0.5s ease;
}
.message-popup-content.hide {
  opacity:0;
  transform: translate(-50%, -60%);
}
.message-popup-content button {
  margin-top:10px;
  padding:5px 15px;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
.message-popup.error .message-popup-content { background-color:#b30000; color:white;}
</style>
</head>
<body>

<form id="removeStudentForm">
    <h4 class="text-center">Remove Student</h4>

    <label for="regNo">Registration Number:</label>
    <input type="text" name="regNo" id="regNo" placeholder="e.g. RDO/MD/CA/2025/002" required>

    <label for="firstName">First Name:</label>
    <input type="text" name="firstName" id="firstName" required>

    <label for="middleName">Middle Name:</label>
    <input type="text" name="middleName" id="middleName">

    <label for="surname">Surname:</label>
    <input type="text" name="surname" id="surname" required>

    <button type="submit">Remove</button>
</form>

<div id="messagePopup" class="message-popup">
    <div class="message-popup-content">
        <p id="messageText"></p>
        <button id="messageOkBtn">OK</button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("removeStudentForm");
    const popup = document.getElementById("messagePopup");
    const messageText = document.getElementById("messageText");
    const okBtn = document.getElementById("messageOkBtn");
    const content = popup.querySelector(".message-popup-content");

    form.addEventListener("submit", (e)=>{
        e.preventDefault();

        // Confirm deletion
        const regNo = document.getElementById("regNo").value.trim();
        const firstName = document.getElementById("firstName").value.trim();
        const middleName = document.getElementById("middleName").value.trim();
        const surname = document.getElementById("surname").value.trim();
        const fullName = firstName + (middleName ? ' '+middleName : '') + ' ' + surname;

        if(!confirm(`Are you sure you want to remove student ${fullName} with Registration Number ${regNo}?`)) {
            return; // Stop deletion if user cancels
        }

        const formData = new FormData(form);

        fetch("removeStudents.php", {
            method:"POST",
            body: formData
        })
        .then(res=>res.json())
        .then(data=>{
            messageText.textContent = data.text;
            popup.classList.remove("error");
            if(data.type==='error') popup.classList.add("error");
            popup.style.display = "flex";

            // Auto-hide after 3s
            setTimeout(()=>{
                content.classList.add("hide");
                setTimeout(()=>{
                    popup.style.display="none"; 
                    // Refresh the form/page after popup disappears
                    window.location.reload();
                },500);
            },3000);

            // Optionally clear form immediately
            if(data.type==='success'){
                form.reset();
            }
        })
        .catch(err=>{
            messageText.textContent = "Something went wrong.";
            popup.classList.add("error");
            popup.style.display = "flex";
        });
    });

    okBtn.addEventListener("click", ()=>{
        content.classList.add("hide");
        setTimeout(()=>{
            popup.style.display="none";
            // Refresh the form/page when user clicks OK
            window.location.reload();
        },500);
    });
});
</script>


</body>
</html>
