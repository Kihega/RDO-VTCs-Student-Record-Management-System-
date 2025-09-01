<?php
header('Content-Type: application/json');

$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db = "rdovtc";

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error) die(json_encode([]));

$branchName = trim($_GET['branch_name'] ?? '');
$courses = [];

if($branchName){
    // Fetch courses associated with the branch using the junction table
    $stmt = $conn->prepare("
        SELECT c.course_name, c.course_code 
        FROM courses c
        INNER JOIN branches_courses bc ON bc.course_id = c.id
        INNER JOIN branches b ON b.id = bc.branch_id
        WHERE b.branch_name = ?
        ORDER BY c.course_name
    ");
    $stmt->bind_param("s", $branchName);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()){
        $courses[] = $row; // Each row: ['course_name'=>..., 'course_code'=>...]
    }
    $stmt->close();
}

$conn->close();
echo json_encode($courses);
