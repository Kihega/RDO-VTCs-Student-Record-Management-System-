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

// Fetch all branches
$result = $conn->query("SELECT branch_name FROM branches ORDER BY branch_name ASC");
$branches = [];
if ($result) {
    $branches = $result->fetch_all(MYSQLI_ASSOC);
} else {
    die("Error fetching branches: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registered Branches</title>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<style>
/* Table styling */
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
    max-width:1200px;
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
table.dataTable tbody tr:hover{ background:#d6eaf8 !important; color:#007BFF; transition:0.3s; }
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
.dataTables_wrapper .dt-buttons button:hover{ background: linear-gradient(90deg, #003366, #005ce6); }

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
<h2>Registered Branches</h2>

<?php if(!empty($branches)): ?>
<table id="branchesTable" class="display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Branch Name</th>
        </tr>
    </thead>
    <tbody>
    <?php $counter = 1; ?>
    <?php foreach($branches as $b): ?>
        <tr>
            <td><?= $counter++; ?></td>
            <td><?= htmlspecialchars($b['branch_name']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center;font-weight:bold;color:#c0392b;">No branches found.</p>
<?php endif; ?>
</div>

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
    $('#branchesTable').DataTable({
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
        order:[[1,'asc']]
    });
});
</script>

</body>
</html>
