<?php
include 'db.php';

$res  = $conn->query("SELECT * FROM attendance ORDER BY id DESC");
$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}

header('Content-Type: application/json');
echo json_encode($rows);
?>
