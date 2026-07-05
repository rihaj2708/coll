<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - QR Attendance</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f1f5f9;display:flex;min-height:100vh;color:#1e293b;}

/* Sidebar */
.sidebar{width:260px;background:linear-gradient(180deg,#0f172a,#1e3a8a);color:white;padding:28px 20px;display:flex;flex-direction:column;justify-content:space-between;}
.brand{text-align:center;margin-bottom:32px;}
.brand h2{font-size:22px;font-weight:700;}
.brand p{font-size:12px;opacity:0.7;margin-top:4px;}
.nav-btn{width:100%;border:none;background:transparent;color:white;text-align:left;padding:13px 16px;margin-bottom:8px;border-radius:12px;font-size:15px;cursor:pointer;transition:all 0.2s;font-weight:500;}
.nav-btn:hover,.nav-btn.active{background:rgba(255,255,255,0.15);transform:translateX(3px);}
.logout-btn{background:rgba(239,68,68,0.18)!important;color:#fecaca!important;text-align:center!important;}

/* Main */
.main{flex:1;padding:30px;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;}
.topbar h1{font-size:26px;font-weight:700;color:#0f172a;}
.topbar p{color:#64748b;font-size:14px;}

/* Stats */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;margin-bottom:28px;}
.stat-card{background:white;border-radius:16px;padding:22px;box-shadow:0 4px 14px rgba(0,0,0,0.06);}
.stat-card h3{color:#64748b;font-size:13px;font-weight:500;margin-bottom:10px;}
.stat-card p{font-size:30px;font-weight:700;color:#0f172a;}

/* Sections */
.section{display:none;}
.section.active{display:block;}
.panel{background:white;border-radius:18px;padding:24px;box-shadow:0 4px 14px rgba(0,0,0,0.06);margin-bottom:20px;}
.panel h3{font-size:18px;font-weight:600;margin-bottom:18px;color:#0f172a;}

/* Forms */
.form-row{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px;}
.form-row input,.form-row select{flex:1;min-width:160px;padding:10px 14px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;color:#0f172a;background:#f8fafc;}
.add-btn{padding:10px 22px;background:#2563eb;color:white;border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;}
.add-btn:hover{background:#1d4ed8;}

/* Tables */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px 14px;text-align:left;border-bottom:1px solid #e2e8f0;font-size:14px;}
th{background:#f1f5f9;color:#475569;font-weight:600;}
.del-btn{padding:6px 14px;background:#fee2e2;color:#991b1b;border:none;border-radius:8px;font-size:13px;cursor:pointer;font-weight:600;}
.del-btn:hover{background:#fecaca;}

/* Badges */
.badge-p{display:inline-block;padding:3px 10px;border-radius:999px;background:#dcfce7;color:#166534;font-size:12px;font-weight:600;}
.badge-a{display:inline-block;padding:3px 10px;border-radius:999px;background:#fee2e2;color:#991b1b;font-size:12px;font-weight:600;}

/* Msg */
.msg{padding:10px 16px;border-radius:10px;font-size:14px;font-weight:500;margin-bottom:14px;display:none;}
.msg.success{background:#dcfce7;color:#166534;display:block;}
.msg.error{background:#fee2e2;color:#991b1b;display:block;}

/* Filter bar */
.filter-bar{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px;}
.filter-bar label{font-size:14px;font-weight:500;color:#374151;}
.filter-bar select{padding:8px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:14px;background:#f8fafc;}

@media(max-width:800px){body{flex-direction:column;}.sidebar{width:100%;}.main{padding:18px;}}
</style>
</head>
<body>

<?php include 'db.php'; ?>

<?php
/* ---- Handle POST actions ---- */
$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add Teacher
    if ($action === 'add_teacher') {
        $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        if ($name && $email) {
            if ($conn->query("INSERT INTO teachers (name, email) VALUES ('$name','$email')")) {
                $msg = "Teacher '$name' added successfully.";
                $msgType = 'success';
            } else {
                $msg = "Error: " . $conn->error;
                $msgType = 'error';
            }
        } else {
            $msg = "Please fill all fields.";
            $msgType = 'error';
        }
    }

    // Delete Teacher
    if ($action === 'delete_teacher') {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM teachers WHERE id=$id");
        $msg = "Teacher deleted."; $msgType = 'success';
    }

    // Add Student
    if ($action === 'add_student') {
        $name   = mysqli_real_escape_string($conn, trim($_POST['name']));
        $sid    = mysqli_real_escape_string($conn, trim($_POST['student_id']));
        $dept   = mysqli_real_escape_string($conn, trim($_POST['dept']));
        $sem    = mysqli_real_escape_string($conn, trim($_POST['semester']));
        if ($name && $sid) {
            if ($conn->query("INSERT INTO students (name, student_id, dept, semester) VALUES ('$name','$sid','$dept','$sem')")) {
                $msg = "Student '$name' added."; $msgType = 'success';
            } else {
                $msg = "Error: " . $conn->error; $msgType = 'error';
            }
        } else {
            $msg = "Name and Student ID are required."; $msgType = 'error';
        }
    }

    // Delete Student
    if ($action === 'delete_student') {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM students WHERE id=$id");
        $msg = "Student deleted."; $msgType = 'success';
    }

    // Delete attendance session
    if ($action === 'delete_attendance') {
        $date    = mysqli_real_escape_string($conn, $_POST['date']);
        $teacher = mysqli_real_escape_string($conn, $_POST['teacher']);
        $subject = mysqli_real_escape_string($conn, $_POST['subject']);
        $sem     = mysqli_real_escape_string($conn, $_POST['semester']);
        $conn->query("DELETE FROM attendance WHERE date='$date' AND teacher='$teacher' AND subject='$subject' AND semester='$sem'");
        $msg = "Attendance record deleted."; $msgType = 'success';
    }
}

/* ---- Fetch data ---- */
$teachers   = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
$students   = $conn->query("SELECT * FROM students ORDER BY id DESC");
$attendance = $conn->query("SELECT * FROM attendance ORDER BY id DESC");

$tCount = $conn->query("SELECT COUNT(*) as c FROM teachers")->fetch_assoc()['c'];
$sCount = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$aCount = $conn->query("SELECT COUNT(*) as c FROM attendance")->fetch_assoc()['c'];
$pCount = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE status='P'")->fetch_assoc()['c'];
$overallPct = $aCount > 0 ? round($pCount / $aCount * 100) . "%" : "N/A";

/* Group attendance by session */
$attRows = [];
$res = $conn->query("SELECT * FROM attendance ORDER BY id DESC");
while ($row = $res->fetch_assoc()) $attRows[] = $row;

$sessions = [];
foreach ($attRows as $r) {
    $key = $r['date'].'|'.$r['teacher'].'|'.$r['subject'].'|'.$r['semester'];
    if (!isset($sessions[$key])) {
        $sessions[$key] = ['date'=>$r['date'],'teacher'=>$r['teacher'],'subject'=>$r['subject'],'semester'=>$r['semester'],'total'=>0,'present'=>0];
    }
    $sessions[$key]['total']++;
    if ($r['status'] === 'P') $sessions[$key]['present']++;
}
?>

<aside class="sidebar">
  <div>
    <div class="brand">
      <h2>⚙️ Admin Panel</h2>
      <p>QR Attendance System</p>
    </div>
    <nav>
      <button class="nav-btn active" onclick="showSection('overview',this)">📊 Overview</button>
      <button class="nav-btn" onclick="showSection('teachers',this)">👨‍🏫 Manage Teachers</button>
      <button class="nav-btn" onclick="showSection('students',this)">🎓 Manage Students</button>
      <button class="nav-btn" onclick="showSection('attendance',this)">📋 Attendance Records</button>
    </nav>
  </div>
  <button class="nav-btn logout-btn" onclick="window.location.href='index.php'">🚪 Logout</button>
</aside>

<main class="main">
  <div class="topbar">
    <div>
      <h1>Admin Dashboard</h1>
      <p>Manage your entire attendance system from here.</p>
    </div>
  </div>

  <?php if ($msg): ?>
    <div class="msg <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <!-- OVERVIEW -->
  <div id="overview" class="section active">
    <div class="stats">
      <div class="stat-card"><h3>Total Teachers</h3><p><?= $tCount ?></p></div>
      <div class="stat-card"><h3>Total Students</h3><p><?= $sCount ?></p></div>
      <div class="stat-card"><h3>Attendance Entries</h3><p><?= $aCount ?></p></div>
      <div class="stat-card"><h3>Overall Present %</h3><p><?= $overallPct ?></p></div>
    </div>

    <div class="panel">
      <h3>Recent Attendance Sessions</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Date</th><th>Teacher</th><th>Subject</th><th>Semester</th><th>Total</th><th>Present</th><th>%</th></tr></thead>
          <tbody>
            <?php foreach (array_slice(array_values($sessions), 0, 10) as $s):
              $pct = $s['total'] > 0 ? round($s['present']/$s['total']*100) : 0;
            ?>
            <tr>
              <td><?= htmlspecialchars($s['date']) ?></td>
              <td><?= htmlspecialchars($s['teacher']) ?></td>
              <td><?= htmlspecialchars($s['subject']) ?></td>
              <td><?= htmlspecialchars($s['semester']) ?></td>
              <td><?= $s['total'] ?></td>
              <td><?= $s['present'] ?></td>
              <td><?= $pct ?>%</td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$sessions): ?>
              <tr><td colspan="7" style="text-align:center;color:#94a3b8;">No sessions yet</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TEACHERS -->
  <div id="teachers" class="section">
    <div class="panel">
      <h3>Add New Teacher</h3>
      <form method="POST">
        <input type="hidden" name="action" value="add_teacher">
        <div class="form-row">
          <input type="text"  name="name"  placeholder="Teacher Name" required>
          <input type="email" name="email" placeholder="Teacher Email" required>
          <button type="submit" class="add-btn">+ Add Teacher</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h3>All Teachers</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Action</th></tr></thead>
          <tbody>
            <?php $teachers->data_seek(0); while ($t = $teachers->fetch_assoc()): ?>
            <tr>
              <td><?= $t['id'] ?></td>
              <td><?= htmlspecialchars($t['name']) ?></td>
              <td><?= htmlspecialchars($t['email']) ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete this teacher?')">
                  <input type="hidden" name="action" value="delete_teacher">
                  <input type="hidden" name="id" value="<?= $t['id'] ?>">
                  <button type="submit" class="del-btn">Delete</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- STUDENTS -->
  <div id="students" class="section">
    <div class="panel">
      <h3>Add New Student</h3>
      <form method="POST">
        <input type="hidden" name="action" value="add_student">
        <div class="form-row">
          <input type="text" name="name"       placeholder="Student Name" required>
          <input type="text" name="student_id" placeholder="Student ID (e.g. STU006)" required>
          <input type="text" name="dept"       placeholder="Department">
          <select name="semester">
            <option value="">Semester</option>
            <option>Sem 3</option><option>Sem 4</option>
            <option>Sem 5</option><option>Sem 6</option>
          </select>
          <button type="submit" class="add-btn">+ Add Student</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h3>All Students</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Name</th><th>Student ID</th><th>Dept</th><th>Semester</th><th>Action</th></tr></thead>
          <tbody>
            <?php $students->data_seek(0); while ($s = $students->fetch_assoc()): ?>
            <tr>
              <td><?= $s['id'] ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td><?= htmlspecialchars($s['student_id']) ?></td>
              <td><?= htmlspecialchars($s['dept']) ?></td>
              <td><?= htmlspecialchars($s['semester']) ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete this student?')">
                  <input type="hidden" name="action" value="delete_student">
                  <input type="hidden" name="id" value="<?= $s['id'] ?>">
                  <button type="submit" class="del-btn">Delete</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ATTENDANCE RECORDS -->
  <div id="attendance" class="section">
    <div class="panel">
      <h3>All Attendance Sessions</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Date</th><th>Teacher</th><th>Subject</th><th>Semester</th><th>Total</th><th>Present</th><th>Absent</th><th>%</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($sessions as $s):
              $pct = $s['total'] > 0 ? round($s['present']/$s['total']*100) : 0;
              $absent = $s['total'] - $s['present'];
            ?>
            <tr>
              <td><?= htmlspecialchars($s['date']) ?></td>
              <td><?= htmlspecialchars($s['teacher']) ?></td>
              <td><?= htmlspecialchars($s['subject']) ?></td>
              <td><?= htmlspecialchars($s['semester']) ?></td>
              <td><?= $s['total'] ?></td>
              <td><span class="badge-p"><?= $s['present'] ?></span></td>
              <td><span class="badge-a"><?= $absent ?></span></td>
              <td><?= $pct ?>%</td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete this session?')">
                  <input type="hidden" name="action"   value="delete_attendance">
                  <input type="hidden" name="date"     value="<?= htmlspecialchars($s['date']) ?>">
                  <input type="hidden" name="teacher"  value="<?= htmlspecialchars($s['teacher']) ?>">
                  <input type="hidden" name="subject"  value="<?= htmlspecialchars($s['subject']) ?>">
                  <input type="hidden" name="semester" value="<?= htmlspecialchars($s['semester']) ?>">
                  <button type="submit" class="del-btn">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$sessions): ?>
              <tr><td colspan="9" style="text-align:center;color:#94a3b8;padding:30px;">No attendance records yet</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<script>
  function showSection(id, btn) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    if (btn) btn.classList.add('active');
  }
</script>

</body>
</html>
