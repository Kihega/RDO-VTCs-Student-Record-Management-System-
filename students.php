<?php
session_start();
$role    = $_SESSION['role'] ?? '';
$myBranch = $_SESSION['branch'] ?? '';

$host="localhost"; 
$user="root"; 
$pass=""; 
$db="rdovtc";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$branches=[];
$result=$conn->query("SELECT branch_name FROM branches ORDER BY branch_name");
if($result){
    while($row=$result->fetch_assoc()) $branches[]=$row['branch_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Filter Students</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f4f8;padding:20px;}
form{background:#fff;padding:20px;border-radius:15px;max-width:450px;margin:auto;box-shadow:0 0 15px rgba(0,128,0,0.4);}
label{display:block;margin-top:12px;}
select{width:100%;padding:10px;margin-top:5px;border-radius:12px;border:1px solid #ccc;}
button{width:100%;padding:10px;background-color:black;color:white;border:none;border-radius:12px;cursor:pointer;margin-top:15px;}
button:hover{background-color:green;}
.hidden{display:none;}
.branch-label{font-weight:bold;margin-top:12px;display:block;}
</style>
<script>
function toggleDuration(){
    const status=document.getElementById("status").value;
    const div=document.getElementById("durationDiv");
    const select=document.getElementById("duration");
    if(status==="Short Course"){div.classList.remove("hidden"); select.setAttribute("required","required");}
    else{div.classList.add("hidden"); select.removeAttribute("required"); select.value="";}
}

// AJAX: fetch courses dynamically by branch name (JSON version)
function fetchCourses(branchName){
    const courseSelect=document.getElementById("course");
    courseSelect.innerHTML='<option value="">Loading...</option>';
    if(!branchName){ courseSelect.innerHTML='<option value="">-- Select Course --</option>'; return; }

    fetch("get_courses.php?branch_name=" + encodeURIComponent(branchName))
        .then(res => res.json())
        .then(data => {
            courseSelect.innerHTML='<option value="">-- Select Course --</option>';
            data.forEach(course => {
                const opt = document.createElement("option");
                opt.value = course.course_code; // use code as value
                opt.textContent = course.course_name;
                courseSelect.appendChild(opt);
            });
        })
        .catch(err=>{
            console.error(err);
            courseSelect.innerHTML='<option value="">Error loading courses</option>';
        });
}
</script>
</head>
<body>

<form method="post" action="studentsList.php" target="_blank">

<?php if(strtolower($role) !== "principal/tc"): ?>
    <!-- Admin & others: full branch select -->
    <label for="branchSelect">Select Branch:</label>
    <select id="branchSelect" name="branch" onchange="fetchCourses(this.value)" required>
        <option value="">-- Select Branch --</option>
        <?php foreach($branches as $b): ?>
            <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
        <?php endforeach; ?>
    </select>
<?php else: ?>
    <!-- Principal/TC: hidden branch input -->
    <input type="hidden" name="branch" value="<?= htmlspecialchars($myBranch) ?>">
    <span class="branch-label">Branch: <?= htmlspecialchars($myBranch) ?></span>
    <script>
        window.addEventListener("DOMContentLoaded", () => fetchCourses("<?= addslashes($myBranch) ?>"));
    </script>
<?php endif; ?>

<label for="Registration_Year">Select Registration Year:</label>
<select id="Registration_Year" name="Registration_Year" required>
    <option value="">-- Select Year --</option>
    <?php for($y=2020;$y<=2050;$y++): ?>
        <option value="<?= $y ?>"><?= $y ?></option>
    <?php endfor; ?>
</select>

<label for="status">Status:</label>
<select id="status" name="status" onchange="toggleDuration()" required>
    <option value="">-- Select Status --</option>
    <option value="Short Course">Short Course</option>
    <option value="Long Course">Long Course</option>
</select>

<div id="durationDiv" class="hidden">
    <label for="duration">Select Duration:</label>
    <select id="duration" name="duration">
        <option value="">-- Select Duration --</option>
        <option value="3months">3 months</option>
        <option value="6months">6 months</option>
    </select>
</div>

<label for="course">Select Course:</label>
<select id="course" name="course" required>
    <option value="">-- Select Course --</option>
</select>

<button type="submit" target="_blank">View Students</button>
</form>

<script>
// Function to send the height of the page to the parent window
function sendHeight() {
    const height = document.body.scrollHeight; 
    window.parent.postMessage({ type: 'setHeight', height: height }, '*');
}
window.addEventListener('load', sendHeight);
window.addEventListener('resize', sendHeight);
</script>

</body>
</html>
