<?php
include 'db.php';

$name = isset($_GET['name']) ? mysqli_real_escape_string($conn, $_GET['name']) : '';
$sem  = isset($_GET['sem'])  ? mysqli_real_escape_string($conn, $_GET['sem'])  : '';

if (!$name) {
    echo json_encode([]);
    exit;
}

$where = "WHERE student_name = '$name'";
if ($sem && $sem !== 'all') {
    $where .= " AND semester = '$sem'";
}

$res  = $conn->query("SELECT * FROM attendance $where ORDER BY id DESC");
$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
?>
