<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Code Attendance System</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }

    body {
      background: linear-gradient(135deg, #1e3c72, #0a70d6);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .container {
      background: white;
      width: 100%;
      max-width: 1000px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr 1fr;
    }

    .left-panel {
      background: url('col.png') no-repeat center center;
      background-size: contain;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: flex-start;
      text-align: left;
      min-height: 40vh;
    }

    .right-panel { padding: 40px; }

    .tabs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      gap: 10px;
    }

    .tab-btn {
      flex: 1; padding: 12px; border: none;
      border-radius: 10px; background: #e3f2fd;
      color: #0d47a1; font-weight: bold; cursor: pointer; transition: 0.3s;
    }

    .tab-btn.active { background: #0d47a1; color: white; }

    .login-form { display: none; animation: fadeIn 0.4s ease-in-out; }
    .login-form.active { display: block; }

    .login-form h2 { margin-bottom: 20px; color: #0d47a1; }

    .form-group { margin-bottom: 20px; }

    .form-group label {
      display: block; margin-bottom: 8px;
      font-weight: bold; color: #333;
    }

    .form-group input {
      width: 100%; padding: 12px;
      border: 1px solid #ccc; border-radius: 10px; font-size: 16px;
    }

    .login-btn {
      width: 100%; padding: 14px;
      background: #0d47a1; color: white;
      border: none; border-radius: 10px;
      font-size: 16px; cursor: pointer; transition: 0.3s;
    }

    .login-btn:hover { background: #1565c0; }

    .error-msg {
      margin-top: 12px; padding: 10px;
      background: #fee2e2; color: #991b1b;
      border-radius: 8px; font-size: 14px;
      display: none; text-align: center;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media(max-width: 768px) {
      .container { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php
// Handle student login — sets a cookie with their name
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role'])) {

    if ($_POST['role'] === 'student') {
        // Map student IDs to names (matches the students table)
        $studentMap = [
            'STU001' => 'Rahim',
            'STU002' => 'Karim',
            'STU003' => 'Amit',
            'STU004' => 'Sohan',
            'STU005' => 'Riya',
        ];
        $sid = strtoupper(trim($_POST['student_id'] ?? ''));
        if (isset($studentMap[$sid])) {
            setcookie('student_name', $studentMap[$sid], time() + 3600, '/');
            setcookie('student_id',   $sid,                time() + 3600, '/');
            header('Location: student.php');
            exit;
        } else {
            $error = "Invalid Student ID. Use STU001–STU005 for testing.";
        }
    }

    if ($_POST['role'] === 'teacher') {
        header('Location: teacher.php');
        exit;
    }

    if ($_POST['role'] === 'admin') {
        header('Location: admin.php');
        exit;
    }
}
?>

<div class="container">
  <div class="left-panel"></div>

  <div class="right-panel">
    <div class="tabs">
      <button class="tab-btn active" onclick="showForm(event,'student')">Student</button>
      <button class="tab-btn"        onclick="showForm(event,'teacher')">Teacher</button>
      <button class="tab-btn"        onclick="showForm(event,'admin')">Admin</button>
    </div>

    <?php if (!empty($error)): ?>
      <div class="error-msg" style="display:block;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Student Login -->
    <form id="student" class="login-form active" method="POST">
      <input type="hidden" name="role" value="student">
      <h2>Student Login</h2>
      <div class="form-group">
        <label>Student ID</label>
        <input type="text" name="student_id" placeholder="e.g. STU001" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>
      </div>
      <button type="submit" class="login-btn">Login</button>
    </form>

    <!-- Teacher Login -->
    <form id="teacher" class="login-form" method="POST">
      <input type="hidden" name="role" value="teacher">
      <h2>Teacher Login</h2>
      <div class="form-group">
        <label>Teacher Email</label>
        <input type="email" name="teacher_email" placeholder="Enter Teacher Email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>
      </div>
      <button type="submit" class="login-btn">Login</button>
    </form>

    <!-- Admin Login -->
    <form id="admin" class="login-form" method="POST">
      <input type="hidden" name="role" value="admin">
      <h2>Admin Login</h2>
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="admin_username" placeholder="Enter Username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>
      </div>
      <button type="submit" class="login-btn">Login</button>
    </form>
  </div>
</div>

<script>
  function showForm(event, role) {
    document.querySelectorAll('.login-form').forEach(f => f.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(role).classList.add('active');
    event.target.classList.add('active');
  }
</script>

</body>
</html>
