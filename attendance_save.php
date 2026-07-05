<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'No data received']);
        exit;
    }

    $date     = mysqli_real_escape_string($conn, $data['date']);
    $teacher  = mysqli_real_escape_string($conn, $data['teacher']);
    $subject  = mysqli_real_escape_string($conn, $data['subject']);
    $semester = mysqli_real_escape_string($conn, $data['semester']);
    $students = $data['students'];

    foreach ($students as $s) {
        $name   = mysqli_real_escape_string($conn, $s['name']);
        $status = mysqli_real_escape_string($conn, $s['status']);
        $conn->query("INSERT INTO attendance (date, teacher, subject, semester, student_name, status)
                      VALUES ('$date', '$teacher', '$subject', '$semester', '$name', '$status')");
    }

    echo json_encode(['success' => true, 'message' => 'Attendance saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
