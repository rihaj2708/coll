<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - QR Attendance</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
    body{background:linear-gradient(135deg,#eef4ff,#f7f9fc);min-height:100vh;display:flex;color:#1f2937;}
    .sidebar{width:280px;background:linear-gradient(180deg,#0f172a,#1e3a8a);color:white;padding:30px 22px;display:flex;flex-direction:column;justify-content:space-between;box-shadow:8px 0 24px rgba(0,0,0,0.08);}
    .brand{text-align:center;margin-bottom:35px;}
    .brand h2{font-size:26px;font-weight:700;letter-spacing:1px;}
    .brand p{font-size:13px;opacity:0.8;margin-top:6px;}
    .menu button{width:100%;border:none;background:transparent;color:white;text-align:left;padding:14px 18px;margin-bottom:12px;border-radius:14px;font-size:16px;cursor:pointer;transition:all 0.3s ease;font-weight:500;}
    .menu button:hover,.menu button.active{background:rgba(255,255,255,0.16);transform:translateX(4px);}
    .logout-btn{background:rgba(239,68,68,0.18)!important;color:#fecaca!important;text-align:center!important;}
    .logout-btn:hover{background:rgba(239,68,68,0.28)!important;}
    .main-content{flex:1;padding:34px;}
    .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;gap:20px;flex-wrap:wrap;}
    .welcome h1{font-size:30px;color:#0f172a;font-weight:700;}
    .welcome p{color:#64748b;margin-top:6px;font-size:15px;}
    .profile-card{background:white;padding:14px 22px;border-radius:18px;display:flex;align-items:center;gap:14px;box-shadow:0 10px 30px rgba(15,23,42,0.08);}
    .avatar{width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px;}
    .profile-info strong{display:block;color:#0f172a;}
    .profile-info span{color:#64748b;font-size:14px;}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:22px;margin-bottom:34px;}
    .card{background:white;border-radius:24px;padding:28px;box-shadow:0 14px 35px rgba(15,23,42,0.07);transition:transform 0.3s ease;position:relative;overflow:hidden;}
    .card:hover{transform:translateY(-6px);}
    .card::after{content:'';position:absolute;right:-25px;top:-25px;width:90px;height:90px;background:rgba(37,99,235,0.06);border-radius:50%;}
    .card h3{color:#475569;font-size:15px;font-weight:500;margin-bottom:14px;}
    .card p{font-size:34px;font-weight:700;color:#0f172a;}
    .section-box{background:white;border-radius:26px;padding:30px;box-shadow:0 14px 35px rgba(15,23,42,0.07);margin-bottom:24px;}
    .section-box h2{color:#0f172a;margin-bottom:20px;font-size:24px;}
    .section-box>p{color:#64748b;line-height:1.7;margin-bottom:8px;}
    .table-wrapper{overflow-x:auto;}
    table{width:100%;border-collapse:collapse;min-width:500px;}
    th,td{padding:14px 16px;text-align:center;border-bottom:1px solid #e2e8f0;}
    th{background:#1d4ed8;color:white;font-weight:600;}
    .present,.absent{display:inline-block;padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;}
    .present{color:#166534;background:#dcfce7;}
    .absent{color:#991b1b;background:#fee2e2;}
    .primary-btn{padding:14px 24px;border:none;border-radius:14px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:white;font-size:15px;font-weight:600;cursor:pointer;box-shadow:0 10px 20px rgba(37,99,235,0.25);transition:transform 0.3s ease;}
    .primary-btn:hover{transform:translateY(-2px);}
    .hidden{display:none;}
    .filter-bar{display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;}
    .filter-bar label{font-weight:500;color:#374151;font-size:14px;}
    .filter-bar select{padding:8px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:14px;color:#0f172a;background:#f8fafc;cursor:pointer;}
    .tab-toggle{display:flex;gap:10px;margin-bottom:24px;}
    .tab-toggle button{padding:10px 20px;border:1px solid #cbd5e1;border-radius:10px;background:#f8fafc;color:#374151;font-size:14px;cursor:pointer;transition:all 0.2s;}
    .tab-toggle button.active{background:#1d4ed8;color:white;border-color:#1d4ed8;}
    .empty-state{text-align:center;padding:40px 20px;color:#94a3b8;}
    .empty-state .icon{font-size:40px;}
    .empty-state p{font-size:15px;margin-top:8px;}
    @media(max-width:900px){body{flex-direction:column;}.sidebar{width:100%;}.main-content{padding:20px;}}
  </style>
</head>
<body>

<?php
// Get student name from cookie
$studentName = isset($_COOKIE['student_name']) ? htmlspecialchars($_COOKIE['student_name']) : 'Student';
$studentId   = isset($_COOKIE['student_id'])   ? htmlspecialchars($_COOKIE['student_id'])   : '';
$initials    = strtoupper(substr($studentName, 0, 2));
?>

<aside class="sidebar">
  <div>
    <div class="brand">
      <h2>QR Attendance</h2>
      <p>Student Smart Portal</p>
    </div>
    <div class="menu">
      <button class="active" onclick="showSection('dashboard',this)">🏠 Dashboard</button>
      <button onclick="showSection('qr',this)">📷 Scan QR</button>
      <button onclick="showSection('history',this)">📊 Attendance History</button>
      <button onclick="showSection('profile',this)">👤 Profile</button>
    </div>
  </div>
  <button class="menu logout-btn" onclick="logoutUser()">🚪 Logout</button>
</aside>

<main class="main-content">
  <div class="topbar">
    <div class="welcome">
      <h1>Welcome Back, <?= $studentName ?> 👋</h1>
      <p>Track attendance, scan QR codes, and monitor academic participation.</p>
    </div>
    <div class="profile-card">
      <div class="avatar"><?= $initials ?></div>
      <div class="profile-info">
        <strong><?= $studentName ?></strong>
        <span>Student · <?= $studentId ?></span>
      </div>
    </div>
  </div>

  <!-- Dashboard -->
  <section id="dashboard" class="content-section">
    <div class="cards">
      <div class="card"><h3>Total Classes</h3><p id="statTotal">—</p></div>
      <div class="card"><h3>Present</h3><p id="statPresent">—</p></div>
      <div class="card"><h3>Absent</h3><p id="statAbsent">—</p></div>
      <div class="card"><h3>Attendance Rate</h3><p id="statRate">—</p></div>
    </div>
  </section>

  <!-- QR -->
  <section id="qr" class="content-section hidden">
    <div class="section-box">
      <h2>QR Attendance Scanner</h2>
      <p>Scan your teacher-generated QR code to instantly mark attendance securely.</p>
      <br>
      <button class="primary-btn" onclick="window.location.href='scan.php'">Open QR Scanner</button>
    </div>
  </section>

  <!-- History -->
  <section id="history" class="content-section hidden">
    <div class="section-box">
      <h2>My Attendance History</h2>

      <div class="tab-toggle">
        <button class="active" onclick="switchTab('summary',this)">📊 Subject Summary</button>
        <button onclick="switchTab('log',this)">📋 Class Log</button>
      </div>

      <!-- Summary -->
      <div id="tab-summary">
        <div class="filter-bar">
          <label>Semester:</label>
          <select id="semFilter" onchange="loadData()">
            <option value="all">All Semesters</option>
            <option value="Sem 3">Sem 3</option>
            <option value="Sem 4">Sem 4</option>
            <option value="Sem 5">Sem 5</option>
            <option value="Sem 6">Sem 6</option>
          </select>
        </div>
        <div class="table-wrapper" id="summaryWrapper">
          <div class="empty-state"><div class="icon">⏳</div><p>Loading...</p></div>
        </div>
      </div>

      <!-- Log -->
      <div id="tab-log" class="hidden">
        <div class="filter-bar">
          <label>Subject:</label>
          <select id="subjectFilter" onchange="renderLog()">
            <option value="all">All Subjects</option>
            <option>Data Structures</option><option>Algorithm</option>
            <option>OS</option><option>Unix</option>
            <option>DBMS</option><option>SQL</option>
            <option>CN</option><option>Cyber Security</option>
          </select>
        </div>
        <div class="table-wrapper" id="logWrapper">
          <div class="empty-state"><div class="icon">⏳</div><p>Loading...</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Profile -->
  <section id="profile" class="content-section hidden">
    <div class="section-box">
      <h2>Student Profile</h2>
      <p><strong>Name:</strong> <?= $studentName ?></p>
      <p><strong>Student ID:</strong> <?= $studentId ?></p>
    </div>
  </section>
</main>

<script>
  const MY_NAME = "<?= $studentName ?>";
  let allRecords = [];

  function showSection(id, btn) {
    document.querySelectorAll('.content-section').forEach(s => s.classList.add('hidden'));
    document.getElementById(id).classList.remove('hidden');
    document.querySelectorAll('.menu button').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    if (id === 'history') loadData();
    if (id === 'dashboard') loadDashboard();
  }

  function switchTab(tab, btn) {
    document.getElementById('tab-summary').classList.toggle('hidden', tab !== 'summary');
    document.getElementById('tab-log').classList.toggle('hidden', tab !== 'log');
    document.querySelectorAll('.tab-toggle button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  }

  function logoutUser() {
    document.cookie = "student_name=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    document.cookie = "student_id=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    window.location.href = 'index.php';
  }

  function loadDashboard() {
    fetch('attendance_fetch.php?name=' + encodeURIComponent(MY_NAME) + '&sem=all')
      .then(r => r.json())
      .then(rows => {
        const total   = rows.length;
        const present = rows.filter(r => r.status === 'P').length;
        const absent  = total - present;
        const rate    = total > 0 ? Math.round(present / total * 100) + "%" : "N/A";
        document.getElementById('statTotal').textContent   = total;
        document.getElementById('statPresent').textContent = present;
        document.getElementById('statAbsent').textContent  = absent;
        document.getElementById('statRate').textContent    = rate;
      })
      .catch(() => {
        ['statTotal','statPresent','statAbsent','statRate'].forEach(id =>
          document.getElementById(id).textContent = "—");
      });
  }

  function loadData() {
    const sem = document.getElementById('semFilter').value;
    fetch('attendance_fetch.php?name=' + encodeURIComponent(MY_NAME) + '&sem=' + encodeURIComponent(sem))
      .then(r => r.json())
      .then(rows => {
        allRecords = rows;
        renderSummary(rows);
        renderLog();
      })
      .catch(() => {
        document.getElementById('summaryWrapper').innerHTML = emptyState("Could not load records from server.");
      });
  }

  function renderSummary(rows) {
    if (!rows.length) {
      document.getElementById('summaryWrapper').innerHTML = emptyState("No attendance records found yet.");
      return;
    }
    const stats = {};
    rows.forEach(r => {
      if (!stats[r.subject]) stats[r.subject] = { total: 0, present: 0 };
      stats[r.subject].total++;
      if (r.status === 'P') stats[r.subject].present++;
    });

    let html = `<table><thead><tr>
      <th>Subject</th><th>Total Classes</th><th>Present</th><th>Absent</th><th>Attendance %</th>
    </tr></thead><tbody>`;

    Object.entries(stats).forEach(([subject, s]) => {
      const pct   = Math.round(s.present / s.total * 100);
      const badge = pct >= 75 ? 'present' : 'absent';
      html += `<tr>
        <td>${subject}</td><td>${s.total}</td><td>${s.present}</td>
        <td>${s.total - s.present}</td>
        <td><span class="${badge}">${pct}%</span></td>
      </tr>`;
    });

    html += `</tbody></table>`;
    document.getElementById('summaryWrapper').innerHTML = html;
  }

  function renderLog() {
    const subFilter = document.getElementById('subjectFilter').value;
    let rows = allRecords;
    if (subFilter !== 'all') rows = rows.filter(r => r.subject === subFilter);

    if (!rows.length) {
      document.getElementById('logWrapper').innerHTML = emptyState("No class records found.");
      return;
    }

    let html = `<table><thead><tr>
      <th>Date</th><th>Subject</th><th>Teacher</th><th>Semester</th><th>Status</th>
    </tr></thead><tbody>`;

    rows.forEach(r => {
      const badge = r.status === 'P'
        ? '<span class="present">Present</span>'
        : '<span class="absent">Absent</span>';
      html += `<tr>
        <td>${r.date}</td><td>${r.subject}</td>
        <td>${r.teacher}</td><td>${r.semester}</td><td>${badge}</td>
      </tr>`;
    });

    html += `</tbody></table>`;
    document.getElementById('logWrapper').innerHTML = html;
  }

  function emptyState(msg) {
    return `<div class="empty-state"><div class="icon">📭</div><p>${msg}</p></div>`;
  }

  // Load dashboard stats on first open
  loadDashboard();
</script>

</body>
</html>
