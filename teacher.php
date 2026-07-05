<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Attendance System</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI';}
body{background:#f1f5f9;}
header{background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#fff;padding:20px;text-align:center;font-size:24px;}
.container{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.08);}
select,button{width:100%;padding:10px;margin-top:8px;border-radius:6px;border:1px solid #ccc;}
button{background:#2563eb;color:#fff;border:none;cursor:pointer;}
button:disabled{background:#94a3b8;}
.present{background:#16a34a;}
.absent{background:#f59e0b;}
.delete{background:#dc2626;color:#fff;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{padding:8px;border-bottom:1px solid #ddd;text-align:center;}
#qr{text-align:center;margin-top:10px;}
.timer{color:red;text-align:center;margin-top:10px;}
.profile{margin-top:10px;font-weight:bold;color:#2563eb;}
.history-table{display:block;max-height:300px;overflow-y:auto;}
#historyHead th{position:sticky;top:0;background:#1e293b;color:#fff;}
.present-badge{background:#16a34a;color:#fff;padding:4px 6px;border-radius:5px;}
.absent-badge{background:#dc2626;color:#fff;padding:4px 6px;border-radius:5px;}
.msg{margin-top:10px;padding:8px;border-radius:6px;text-align:center;font-weight:bold;display:none;}
.msg.success{background:#dcfce7;color:#166534;display:block;}
.msg.error{background:#fee2e2;color:#991b1b;display:block;}
</style>
</head>

<body>

<header>🎓 Smart Attendance Dashboard</header>

<div class="container">

<div class="card">
  <h3>Teacher</h3>
  <select id="teacherName">
    <option value="">Select Teacher</option>
    <option>Jahir</option>
    <option>Tuhin</option>
    <option>Abdul</option>
    <option>Ankit</option>
  </select>

  <select id="subject">
    <option value="">Select Subject</option>
  </select>

  <div class="profile" id="profileBox"></div>
</div>

<div class="card">
  <h3>Semester</h3>
  <select id="semester">
    <option>Sem 3</option>
    <option>Sem 4</option>
    <option>Sem 5</option>
    <option>Sem 6</option>
  </select>
</div>

<div class="card">
  <h3>QR Code</h3>
  <button onclick="generateQR()">Generate QR</button>
  <div id="qr"></div>
  <div id="timer" class="timer"></div>
</div>

<div class="card">
  <h3>Live Attendance</h3>
  <table>
    <thead>
      <tr>
        <th>Name</th><th>Dept</th><th>Subject</th><th>Status</th>
      </tr>
    </thead>
    <tbody id="students"></tbody>
  </table>

  <button id="saveBtn" onclick="saveToday()" disabled>Save Attendance</button>
  <div id="saveMsg" class="msg"></div>

  <select id="pdfFilter" style="margin-top:12px;">
    <option value="all">All Semesters</option>
    <option value="3">Sem 3</option>
    <option value="4">Sem 4</option>
    <option value="5">Sem 5</option>
    <option value="6">Sem 6</option>
  </select>
  <button onclick="downloadPDF()">Download PDF</button>
</div>

<div class="card">
  <h3>History</h3>
  <table class="history-table">
    <thead id="historyHead"></thead>
    <tbody id="historyBody"></tbody>
  </table>
</div>

</div>

<script>
let studentsData = [
  {name:"Rahim", dept:"CSE", status:"P"},
  {name:"Karim", dept:"CSE", status:"P"},
  {name:"Amit",  dept:"ECE", status:"P"},
  {name:"Sohan", dept:"ME",  status:"P"},
  {name:"Riya",  dept:"CE",  status:"P"}
];

let qrActive = false;

const teacherMap = {
  Jahir: ["Data Structures","Algorithm"],
  Tuhin: ["OS","Unix"],
  Abdul: ["DBMS","SQL"],
  Ankit: ["CN","Cyber Security"]
};

document.getElementById('teacherName').onchange = () => {
  let t = document.getElementById('teacherName').value;
  let sub = document.getElementById('subject');
  sub.innerHTML = '<option value="">Select Subject</option>';
  if (teacherMap[t]) {
    teacherMap[t].forEach(s => sub.innerHTML += `<option>${s}</option>`);
  }
  document.getElementById('profileBox').innerText = t ? "👨‍🏫 " + t : "";
  checkSaveBtn();
  renderStudents();
};

document.getElementById('subject').onchange = () => {
  checkSaveBtn();
  renderStudents();
};

function checkSaveBtn() {
  const teacher  = document.getElementById('teacherName').value;
  const subject  = document.getElementById('subject').value;
  document.getElementById('saveBtn').disabled = !(teacher && subject && qrActive);
}

function renderStudents() {
  const subject = document.getElementById('subject').value;
  document.getElementById('students').innerHTML = studentsData.map((s, i) => `
    <tr>
      <td>${s.name}</td>
      <td>${s.dept}</td>
      <td>${subject || "-"}</td>
      <td>
        <button class="${s.status === "P" ? "present" : "absent"}" onclick="toggle(${i})">
          ${s.status}
        </button>
      </td>
    </tr>`).join("");
}

function toggle(i) {
  studentsData[i].status = studentsData[i].status === "P" ? "A" : "P";
  renderStudents();
}

function generateQR() {
  if (!document.getElementById('teacherName').value) {
    alert("Select Teacher first");
    return;
  }
  document.getElementById('qr').innerHTML = "";
  qrActive = true;

  new QRCode(document.getElementById('qr'), {
    text: "Attendance-" + Date.now(),
    width: 150,
    height: 150
  });

  let t = 300;
  let inter = setInterval(() => {
    document.getElementById('timer').innerText = "Expires in " + t + "s";
    t--;
    if (t < 0) {
      clearInterval(inter);
      document.getElementById('qr').innerHTML = "";
      document.getElementById('timer').innerText = "Expired";
      qrActive = false;
      checkSaveBtn();
    }
  }, 1000);

  checkSaveBtn();
}

function showMsg(text, type) {
  const el = document.getElementById('saveMsg');
  el.textContent = text;
  el.className = 'msg ' + type;
  setTimeout(() => el.style.display = 'none', 3000);
}

function saveToday() {
  const teacher  = document.getElementById('teacherName').value;
  const subject  = document.getElementById('subject').value;
  const semester = document.getElementById('semester').value;

  if (!teacher || !subject) {
    alert("Please select teacher and subject");
    return;
  }

  const payload = {
    date:     new Date().toLocaleDateString(),
    teacher:  teacher,
    subject:  subject,
    semester: semester,
    students: studentsData.map(s => ({ name: s.name, status: s.status }))
  };

  fetch('attendance_save.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showMsg("✅ Attendance saved to database!", "success");
      renderHistory();
    } else {
      showMsg("❌ Error: " + data.message, "error");
    }
  })
  .catch(() => showMsg("❌ Could not connect to server", "error"));
}

function renderHistory() {
  fetch('attendance_fetch_all.php')
    .then(r => r.json())
    .then(rows => {
      if (!rows.length) {
        document.getElementById('historyHead').innerHTML = "";
        document.getElementById('historyBody').innerHTML = "<tr><td colspan='6'>No records yet</td></tr>";
        return;
      }

      const names = [...new Set(studentsData.map(s => s.name))];

      document.getElementById('historyHead').innerHTML = `<tr>
        <th>Date</th><th>Teacher</th><th>Subject</th><th>Sem</th><th>Delete</th>
        ${names.map(n => `<th>${n}</th>`).join("")}
      </tr>`;

      // Group rows by date+teacher+subject+semester
      const groups = {};
      rows.forEach(r => {
        const key = r.date + '|' + r.teacher + '|' + r.subject + '|' + r.semester;
        if (!groups[key]) groups[key] = { date: r.date, teacher: r.teacher, subject: r.subject, semester: r.semester, ids: [], students: {} };
        groups[key].students[r.student_name] = r.status;
        groups[key].ids.push(r.id);
      });

      document.getElementById('historyBody').innerHTML = Object.values(groups).map(g => `
        <tr>
          <td>${g.date}</td>
          <td>${g.teacher}</td>
          <td>${g.subject}</td>
          <td>${g.semester}</td>
          <td><button class="delete" onclick="deleteRecord('${g.date}','${g.teacher}','${g.subject}','${g.semester}')">Delete</button></td>
          ${names.map(n => `<td>${g.students[n] === 'P'
            ? '<span class="present-badge">P</span>'
            : '<span class="absent-badge">A</span>'}</td>`).join("")}
        </tr>`).join("");
    })
    .catch(() => {
      document.getElementById('historyBody').innerHTML = "<tr><td colspan='6'>Could not load history</td></tr>";
    });
}

function deleteRecord(date, teacher, subject, semester) {
  if (!confirm("Delete this attendance record?")) return;
  fetch('attendance_delete.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ date, teacher, subject, semester })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) renderHistory();
    else alert("Delete failed: " + data.message);
  });
}

function downloadPDF() {
  const { jsPDF } = window.jspdf;
  let doc = new jsPDF();

  fetch('attendance_fetch_all.php')
    .then(r => r.json())
    .then(rows => {
      if (!rows.length) { alert("No history"); return; }

      const filter = document.getElementById('pdfFilter').value;
      const filtered = filter === 'all' ? rows : rows.filter(r => r.semester === 'Sem ' + filter);

      const stats = {};
      filtered.forEach(r => {
        if (!stats[r.student_name]) stats[r.student_name] = { present: 0, total: 0, dept: '', subject: r.subject };
        stats[r.student_name].total++;
        if (r.status === 'P') stats[r.student_name].present++;
      });

      let y = 10;
      doc.setFontSize(16);
      doc.text("Attendance Report", 10, y); y += 10;
      doc.setFontSize(11);
      doc.text("Name", 10, y); doc.text("Subject", 70, y);
      doc.text("Present", 120, y); doc.text("Total", 150, y); doc.text("%", 180, y);
      y += 6; doc.line(10, y, 200, y); y += 7;

      Object.entries(stats).forEach(([name, s]) => {
        const per = ((s.present / s.total) * 100).toFixed(1);
        doc.text(name, 10, y); doc.text(s.subject, 70, y);
        doc.text(String(s.present), 120, y); doc.text(String(s.total), 150, y);
        doc.text(per + "%", 180, y);
        y += 7;
        if (y > 280) { doc.addPage(); y = 10; }
      });

      doc.save("attendance_report.pdf");
    });
}

renderStudents();
renderHistory();
</script>

</body>
</html>
