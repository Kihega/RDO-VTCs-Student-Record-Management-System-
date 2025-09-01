<?php
session_start();

// Protect page
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$role   = $_SESSION['role'] ?? '';
$myBranch = $_SESSION['branch'] ?? '';

$host="localhost"; 
$user="root"; 
$pass=""; 
$db="rdovtc";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("Connection failed");

$branch   = $_POST['branch'] ?? '';
$course   = $_POST['course'] ?? '';
$status   = $_POST['status'] ?? '';
$duration = $_POST['duration'] ?? '';
$year     = $_POST['Registration_Year'] ?? '';

// Force branch for Principal/TC
if (strtolower($role) === "principal/tc") {
    $branch = $myBranch;
}

$students=[];
if(($branch || strtolower($role)!=="principal/tc") && $course && $status){
    $query="SELECT * FROM student WHERE course=? AND status=?";
    $types="ss";
    $params=[$course,$status];

    if(!empty($branch)){
        $query .= " AND Branch_Name=?";
        $types .= "s";
        $params[] = $branch;
    }

    if($status==='Short Course' && $duration){ 
        $query.=" AND duration=?"; 
        $types.="s"; 
        $params[]=$duration; 
    }
    if($year){ 
        $query.=" AND YEAR(Registration_Date)=?"; 
        $types.="i"; 
        $params[]=(int)$year; 
    }

    $stmt=$conn->prepare($query);
    if(!$stmt) die("Prepare failed: ".$conn->error);
    $stmt->bind_param($types,...$params);
    $stmt->execute();
    $result=$stmt->get_result();
    while($row=$result->fetch_assoc()) $students[]=$row;
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students List</title>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<style>
body {
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:#f5f7fa;
    padding:20px;
    color:#2c3e50;
}
h2 {
    text-align:center;
    margin-bottom:20px;
    font-size:1.6rem;
}
.table-container {
    max-width:1400px;
    margin:auto;
    background:#fff;
    padding:15px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    overflow-x:auto;
}
table.dataTable {
    width:100%;
    border-collapse:collapse;
    font-size:0.85rem;
}
/* Headers aligned left */
table.dataTable thead th {
    background: linear-gradient(90deg, #004a99, #007bff);
    color:white;
    font-weight:600;
    position:sticky;
    top:0;
    white-space:nowrap;
    padding:12px;
    text-align:left !important;
}
/* Body cells aligned left */
table.dataTable tbody td {
    padding:10px 12px;
    text-align:left !important;
    white-space:nowrap;
    color:#555;
}
table.dataTable tbody tr:nth-child(even){ background:#ecf0f1; }
table.dataTable tbody tr:hover{
    background:#d6eaf8 !important;
    color:#007BFF;
    transition:0.3s;
}

/* DataTables buttons style */
.dataTables_wrapper .dt-buttons button {
    background: linear-gradient(90deg, #004a99, #007bff);
    color:white;
    border:none;
    border-radius:6px;
    padding:6px 12px;
    font-weight:bold;
    margin:3px 5px 10px 0;
    transition:0.3s;
    cursor:pointer;
}
.dataTables_wrapper .dt-buttons button:hover{
    background: linear-gradient(90deg, #003366, #005ce6);
}

/* Responsive adjustments */
@media(max-width:768px){
    .dataTables_wrapper .dt-buttons button{padding:4px 8px;font-size:0.7rem;}
}
@media(max-width:480px){
    table.dataTable thead th,
    table.dataTable tbody td{font-size:0.65rem;padding:4px 2px;}
    .dataTables_wrapper .dt-buttons button{padding:3px 6px;font-size:0.6rem;}
}
</style>
</head>
<body>
<div class="table-container">
<h2>Students List</h2>

<?php if($students): ?>
<table id="studentsTable" class="display nowrap" style="width:100%">
<thead>
<tr>
<th>#</th><th>First Name</th><th>Middle Name</th><th>Surname</th><th>Course</th><th>Gender</th>
<th>Date of Birth</th><th>Village</th><th>Ward</th><th>District</th><th>Region</th>
<th>Education Level</th><th>Telephone</th><th>Registration No</th><th>Registration Date</th>
<th>Residential Status</th><th>Std VII</th><th>Form IV</th><th>Status</th><th>Duration</th><th>Sponsor</th>
<th>Guardian Name</th><th>Guardian Address</th><th>Guardian Telephone</th><th>Occupation</th>
</tr>
</thead>
<tbody>
<?php foreach($students as $i=>$s): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= htmlspecialchars($s['First_Name']) ?></td>
<td><?= htmlspecialchars($s['Middle_Name']) ?></td>
<td><?= htmlspecialchars($s['Surname']) ?></td>
<td><?= htmlspecialchars($s['course']) ?></td>
<td><?= htmlspecialchars($s['Gender']) ?></td>
<td><?= htmlspecialchars($s['Date_Of_Birth']) ?></td>
<td><?= htmlspecialchars($s['Village']) ?></td>
<td><?= htmlspecialchars($s['Ward']) ?></td>
<td><?= htmlspecialchars($s['District']) ?></td>
<td><?= htmlspecialchars($s['Region']) ?></td>
<td><?= htmlspecialchars($s['education_level']) ?></td>
<td><?= htmlspecialchars($s['Student_Telephone']) ?></td>
<td><?= htmlspecialchars($s['Registration_Number']) ?></td>
<td><?= htmlspecialchars($s['Registration_Date']) ?></td>
<td><?= htmlspecialchars($s['Residential_Status']) ?></td>
<td><?= htmlspecialchars($s['Std_VII_Index_No']) ?></td>
<td><?= htmlspecialchars($s['Form_IV_Index_No']) ?></td>
<td><?= htmlspecialchars($s['status']) ?></td>
<td><?= htmlspecialchars($s['duration']) ?></td>
<td><?= htmlspecialchars($s['Sponsor']) ?></td>
<td><?= htmlspecialchars($s['Guardian_Full_Name']) ?></td>
<td><?= htmlspecialchars($s['Guardian_Address']) ?></td>
<td><?= htmlspecialchars($s['Guardian_Telephone']) ?></td>
<td><?= htmlspecialchars($s['Occupation']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<p style="text-align:center;font-size:16px;color:#c0392b;">No students found matching the selected criteria.</p>
<?php endif; ?>
</div>

<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
$(document).ready(function(){
    $('#studentsTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend:'copy', text:'Copy' },
            { extend:'csv', text:'CSV' },
            { extend:'excel', text:'Excel' },
            { extend:'pdfHtml5', text:'PDF', orientation:'landscape', pageSize:'A4' },
            { extend:'print', text:'Print' }
        ],
        scrollX:true,
        paging:true,
        pageLength:20,
        lengthMenu:[10,20,50,100],
        order:[[0,'asc']] // order by sequential number
    });
});
</script>
</body>
</html>
