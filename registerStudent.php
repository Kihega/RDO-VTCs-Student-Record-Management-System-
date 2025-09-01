<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$role = $_SESSION['role'] ?? '';
$myBranch = $_SESSION['branch'] ?? '';

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rdovtc";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== FETCH BRANCHES =====
$branches = [];
$branchResult = $conn->query("SELECT id, branch_name FROM branches ORDER BY branch_name ASC");
if ($branchResult && $branchResult->num_rows > 0) {
    while ($row = $branchResult->fetch_assoc()) {
        $branches[] = $row;
    }
}

// Initialize popup variables
$message = '';
$status = '';
if (isset($_SESSION['popup_message'])) {
    $message = $_SESSION['popup_message'];
    $status = $_SESSION['popup_status'];
    unset($_SESSION['popup_message'], $_SESSION['popup_status']);
}

// --- POST handling ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $conn->real_escape_string($_POST['First_Name']);
    $middleName = $conn->real_escape_string($_POST['Middle_Name']);
    $surname = $conn->real_escape_string($_POST['Surname']);
    $gender = $conn->real_escape_string($_POST['Gender']);
    $branch = $conn->real_escape_string($_POST['Branch_Name']);
    $course = $conn->real_escape_string($_POST['course']); // now course code
    $dob = $conn->real_escape_string($_POST['Date_Of_Birth']);
    $village = $conn->real_escape_string($_POST['Village']);
    $ward = $conn->real_escape_string($_POST['Ward']);
    $district = $conn->real_escape_string($_POST['District']);
    $region = $conn->real_escape_string($_POST['Region']);
    $sponsor = $conn->real_escape_string($_POST['Sponsor']);

    $education = $conn->real_escape_string($_POST['education_level']);
    $telephone = $conn->real_escape_string($_POST['Student_Telephone']);
    $regNo = $conn->real_escape_string($_POST['Registration_Number']);
    $regDate = $conn->real_escape_string($_POST['Registration_Date']);
    $residence = $conn->real_escape_string($_POST['Residential_Status']);
    $premNo = $conn->real_escape_string($_POST['Prem_No']);
    $stdVII = $conn->real_escape_string($_POST['Std_VII_Index_No']);
    $formIV = $conn->real_escape_string($_POST['Form_IV_Index_No']);
    $status = $conn->real_escape_string($_POST['status']);
    $duration = $conn->real_escape_string($_POST['duration'] ?? '');
    $guardianName = $conn->real_escape_string($_POST['Guardian_Full_Name']);
    $guardianAddress = $conn->real_escape_string($_POST['Guardian_Address']);
    $guardianPhone = $conn->real_escape_string($_POST['Guardian_Telephone']);
    $occupation = $conn->real_escape_string($_POST['Occupation']);
    $createdAt = date('Y-m-d H:i:s');

    $sql = "INSERT INTO student
        (First_Name, Middle_Name, Surname, Gender, course, Date_Of_Birth, Village, Ward, District, Region, education_level, Student_Telephone, Registration_Number, Registration_Date, Residential_Status, Prem_No, Std_VII_Index_No, Form_IV_Index_No, status, duration, Sponsor, Branch_Name, Guardian_Full_Name, Guardian_Address, Guardian_Telephone, Occupation, created_at)
        VALUES 
        ('$firstName', '$middleName', '$surname', '$gender', '$course', '$dob', '$village', '$ward', '$district', '$region', '$education', '$telephone', '$regNo', '$regDate', '$residence', '$premNo', '$stdVII', '$formIV', '$status', '$duration', '$$sponsor','$branch', '$guardianName', '$guardianAddress', '$guardianPhone', '$occupation', '$createdAt')";

    if ($conn->query($sql)) {
        $_SESSION['popup_message'] = "Student registered successfully!";
        $_SESSION['popup_status'] = "success";
    } else {
        $_SESSION['popup_message'] = "Error: " . $conn->error;
        $_SESSION['popup_status'] = "error";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RDO Application Form</title>
<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<style>
.popup-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(88,81,81,0.6); justify-content: center; align-items: center; z-index: 1000; }
.popup-box { background: white; padding: 20px; border-radius: 8px; font-size: 18px; font-weight: bold; text-align: center; min-width: 300px; }
.popup-success { color: green; }
.popup-error { color: red; }
.hidden { display: none; }
</style>
</head>
<body>

<form class="rdo-form" method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
  <h1>Student Information</h1>
  <div class="form-grid">
    <div class="field"><label>First Name</label><input type="text" name="First_Name" required></div>
    <div class="field"><label>Middle Name</label><input type="text" name="Middle_Name" ></div>
    <div class="field"><label>Surname</label><input type="text" name="Surname" required></div>

    <!-- Branch Selection -->
    <div class="field">
    <?php if(strtolower($role) !== "principal/tc"): ?>
        <label for="Branch_Name">Centre of Registration</label>
        <select id="branchSelect" name="Branch_Name" required>
            <option value="">-- Select Centre of Registration --</option>
            <?php foreach ($branches as $branch): ?>
                <option value="<?= htmlspecialchars($branch['branch_name']); ?>"><?= htmlspecialchars($branch['branch_name']); ?></option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <label>Centre of Registration</label>
        <input type="hidden" name="Branch_Name" value="<?= htmlspecialchars($myBranch) ?>">
        <span><?= htmlspecialchars($myBranch) ?></span>
    <?php endif; ?>
    </div>

    <!-- Course Selection -->
    <div class="field">
      <label for="courseSelect">Course Registered</label>
      <select id="courseSelect" name="course" required>
        <option value="">-- Select Course --</option>
      </select>
    </div>

    <!-- Rest of student fields -->
    <div class="field"><label>Date of Birth</label><input type="text" id="dob" name="Date_Of_Birth" ></div>
    <div class="field"><label>Village/Street</label><input type="text" name="Village"  ></div>
    <div class="field"><label>Ward</label><input type="text" name="Ward" ></div>
    <div class="field"><label>District</label><input type="text" name="District" ></div>
    <div class="field"><label>Region</label><input type="text" name="Region" ></div>
    <div class="field"><label>Education Level</label>
      <select name="education_level" >
        <option value="">-- Select Education Level --</option>
        <option value="primary">Primary Level</option>
        <option value="secondary">Secondary Level</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div class="field"><label>Telephone Number</label><input type="tel" name="Student_Telephone" placeholder="+255XXXXXXXXX" ></div>
    <div class="field"><label>Registration Number</label><input type="text" name="Registration_Number" placeholder="RRR/RRR/RR/000/000" ></div>
    <div class="field"><label>Registration Date</label><input type="text" id="registration_date" name="Registration_Date" required></div>
    <div class="field"><label>Residence</label>
      <select name="Residential_Status" >
        <option value="">-- Select Residence --</option>
        <option value="Day">Day</option>
        <option value="Boarding">Boarding</option> 
      </select>
    </div>

    <div class="field">
      <label>Student Registration Status</label>
      <select name="status" id="status" required>
        <option value="">-- Select Registration Status--</option>
        <option value="Long Course">Long Course</option>
        <option value="Short Course">Short Course</option>
      </select>
    </div>
    <div class="field hidden" id="durationDiv">
      <label>Duration</label>
      <select name="duration" id="duration">
        <option value="">-- Select Duration of Study--</option>
        <option value="3months">3 Months</option>
        <option value="6months">6 Months</option>
      </select>
    </div>
      <div class="field">
      <label>Sponsor</label>
      <select name="Sponsor" id="Sponsor" >
        <option value="">-- Select Sponsor--</option>
        <option value="OSP">Ophans Support</option>
        <option value="PRIVATE">Private</option>
      </select>
    </div>

    <div class="field"><label>Prem No</label><input type="text" name="Prem_No" placeholder="P000/000/000"></div>
    <div class="field"><label>Std VII Index #</label><input type="text" name="Std_VII_Index_No" placeholder="PS000/000/000"></div>
    <div class="field"><label>Form IV Index #</label><input type="text" name="Form_IV_Index_No" placeholder="S000/000/000"></div>
  </div>

  <!-- Gender -->
  <label>Gender:</label>
<div >
    <input type="radio" id="gender_male" name="Gender" value="Male" >
    <label for="gender_male">Male</label>

    <input type="radio" id="gender_female" name="Gender" value="Female" >
    <label for="gender_female">Female</label>

    <input type="radio" id="gender_other" name="Gender" value="Other" >
    <label for="gender_other">Other</label>
</div>

<h2>Parents/Guardian Information</h2>
<div class="form-grid">
    <div class="field"><label>Parent/Guardian Name</label><input type="text" name="Guardian_Full_Name" ></div>
    <div class="field"><label>Address</label><input type="text" name="Guardian_Address" ></div>
    <div class="field"><label>Telephone</label><input type="tel" name="Guardian_Telephone" placeholder="+255XXXXXXXXX" ></div>
    <div class="field"><label>Occupation</label><input type="text" name="Occupation" ></div>
</div>

<button type="submit">Register</button>
</form>

<div class="popup-overlay" id="popup"><div class="popup-box" id="popupBox"></div></div>

<?php if (!empty($message)): ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const popup = document.getElementById('popup');
    const popupBox = document.getElementById('popupBox');
    popupBox.textContent = "<?= addslashes($message); ?>";
    popupBox.classList.add("popup-<?= $status; ?>");
    popup.style.display = "flex";
    popup.addEventListener('click', () => { popup.style.display = "none"; });
});
</script>
<?php endif; ?>

<script>
flatpickr("#dob", {dateFormat: "Y-m-d", maxDate: "today"});
flatpickr("#registration_date", {dateFormat: "Y-m-d"});

// Dynamic branch → course and status → duration
document.addEventListener("DOMContentLoaded", () => {
    const courseSelect = document.getElementById("courseSelect");
    const branchSelect = document.getElementById("branchSelect");
    const statusSelect = document.getElementById("status");
    const durationDiv = document.getElementById("durationDiv");
    const durationSelect = document.getElementById("duration");

    function toggleDuration() {
        if(statusSelect.value === "Short Course") {
            durationDiv.classList.remove("hidden");
            durationSelect.setAttribute("required","required");
        } else {
            durationDiv.classList.add("hidden");
            durationSelect.removeAttribute("required");
            durationSelect.value = "";
        }
    }
    statusSelect.addEventListener("change", toggleDuration);

    function fetchCourses(branch) {
        courseSelect.innerHTML = '<option value="">Loading...</option>';
        if(!branch){ 
            courseSelect.innerHTML = '<option value="">-- Select Course --</option>'; 
            return; 
        }

        fetch("get_courses.php?branch_name=" + encodeURIComponent(branch))
            .then(res => res.json())
            .then(data => {
                courseSelect.innerHTML = '<option value="">-- Select Course --</option>';
                data.forEach(course => {
                    let opt = document.createElement("option");
                    opt.value = course.course_code;  // submit course code
                    opt.textContent = course.course_name; // show course name
                    courseSelect.appendChild(opt);
                });
            })
            .catch(() => { 
                courseSelect.innerHTML = '<option value="">Error loading courses</option>'; 
            });
    }

    <?php if(strtolower($role) === "principal/tc"): ?>
        fetchCourses("<?= addslashes($myBranch) ?>");
    <?php endif; ?>

    if(branchSelect) {
        branchSelect.addEventListener("change", () => fetchCourses(branchSelect.value));
    }
});
</script>

</body>
</html>
