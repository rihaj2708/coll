<?php
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No data']);
    exit;
}

$date     = mysqli_real_escape_string($conn, $data['date']);
$teacher  = mysqli_real_escape_string($conn, $data['teacher']);
$subject  = mysqli_real_escape_string($conn, $data['subject']);
$semester = mysqli_real_escape_string($conn, $data['semester']);

$result = $conn->query("DELETE FROM attendance
    WHERE date='$date' AND teacher='$teacher' AND subject='$subject' AND semester='$semester'");

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
