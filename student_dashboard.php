<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE student_id = ?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="student's dashboard.css">
<link href="https://fonts.googleapis.com/css2?family=Jacques+Francois+Shadow&display=swap" rel="stylesheet">
</head>

<body>

<div class="navbar">
  <div class="nav-left">
    <img src="logo.png" alt="Logo" class="logo">
    <div class="nav-links">
      <a href="about.php">About us</a>
    </div>
    <input type="text" id="searchBar" class="search-bar" placeholder="Search" onkeyup="searchSchedule(this.value)">
  </div>

  <div class="select">
    <button class="nav-btn active-btn" onclick="showPage('schedule', this)">Schedule</button>
    <button class="nav-btn" onclick="showPage('cor', this)">COR</button>
    <button class="nav-btn" onclick="showPage('grades', this)">Grades</button>
    <button class="nav-btn" onclick="confirmLogout()">Logout</button>
  </div>
</div>

<div class="container">

  <div class="sidebar">
    <img src="icon.jpeg" alt="Profile" class="profile_icon">

    <h4><?= htmlspecialchars($student['fname'] . " " . $student['lname']) ?></h4>
    <h5><?= htmlspecialchars($student['school_id']) ?></h5>
    <h5><a href="#"><?= htmlspecialchars($student['email']) ?></a></h5>
    <h5><?= htmlspecialchars($student['contact_number']) ?></h5>
    <h5><?= htmlspecialchars($student['course']) ?> - Year <?= htmlspecialchars($student['year_level']) ?></h5>
  </div>

  <div class="main">

    <!-- SCHEDULE -->
    <div id="schedule" class="section active">
      <div class="title">MY CLASS SCHEDULE</div>

      <div class="upper-table">
        <div class="upper-table-header">
          <div>SCHOOL ID</div>
          <div>SMS</div>
          <div>PROVINCE</div>
          <div>MUNICIPALITY</div>
          <div>NATION</div>
          <div>TYPE</div>
        </div>
      </div>

      <div class="lower-table">
        <div class="upper-table-header">
          <div><?= htmlspecialchars($student['school_id']) ?></div>
          <div><?= htmlspecialchars($student['contact_number']) ?></div>
          <div>Eden Garden</div>
          <div>Fiore</div>
          <div>Philippines</div>
          <div>Senior High School</div>
        </div>
      </div>

      <br>

      <div class="table-scroll">
        <div class="table-container">
          <div class="table-header table-grid">
            <div>#</div>
            <div>Code</div>
            <div>Description</div>
            <div>Lec Unit</div>
            <div>Lab Unit</div>
            <div>Credit Unit</div>
            <div>Section</div>
            <div>Schedule</div>
            <div>Room</div>
            <div>Teacher</div>
            <div>Email</div>
            <div>Status</div>
          </div>

          <div id="scheduleList"></div>
        </div>
      </div>
    </div>

    <!-- COR -->
    <div id="cor" class="section">
      <div class="title">CERTIFICATE OF REGISTRATION</div>

      <div style="background:white; color:#350200; padding:20px; border:2px solid #350200; font-family:Arial, sans-serif;">

        <div style="display:flex; align-items:center; justify-content:space-between; border-bottom:2px solid #350200; padding-bottom:10px;">
          <div style="display:flex; align-items:center; gap:15px;">
            <img src="logo.png" style="width:70px; height:70px; border-radius:50%;">
            <div>
              <h2 style="margin:0;">HERO ACADEMIA</h2>
              <p style="margin:0;">Certificate of Registration</p>
            </div>
          </div>

          <div style="border:2px solid #350200; padding:10px; font-weight:bold;">
            COR
          </div>
        </div>

        <br>

        <table style="width:100%; border-collapse:collapse; font-size:14px;">
          <tr>
            <td style="border:1px solid #350200; padding:8px;"><b>Student Name:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['fname'] . " " . $student['lname']) ?>
            </td>

            <td style="border:1px solid #350200; padding:8px;"><b>Student ID:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['school_id']) ?>
            </td>
          </tr>

          <tr>
            <td style="border:1px solid #350200; padding:8px;"><b>Course:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['course']) ?>
            </td>

            <td style="border:1px solid #350200; padding:8px;"><b>Year Level:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['year_level']) ?>
            </td>
          </tr>

          <tr>
            <td style="border:1px solid #350200; padding:8px;"><b>Email:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['email']) ?>
            </td>

            <td style="border:1px solid #350200; padding:8px;"><b>Contact:</b></td>
            <td style="border:1px solid #350200; padding:8px;">
              <?= htmlspecialchars($student['contact_number']) ?>
            </td>
          </tr>

          <tr>
            <td style="border:1px solid #350200; padding:8px;"><b>Status:</b></td>
            <td style="border:1px solid #350200; padding:8px;" colspan="3">
              <?= htmlspecialchars($student['status']) ?>
            </td>
          </tr>
        </table>

        <br>

        <h3 style="text-align:center; margin:10px 0;">ENROLLED SUBJECTS / SCHEDULE</h3>

        <div class="table-scroll">
          <table style="width:100%; min-width:1000px; border-collapse:collapse; font-size:13px; text-align:center;">
            <tr style="background:#bd935e; color:#350200;">
              <th style="border:1px solid #350200; padding:8px;">#</th>
              <th style="border:1px solid #350200; padding:8px;">Code</th>
              <th style="border:1px solid #350200; padding:8px;">Subject Title</th>
              <th style="border:1px solid #350200; padding:8px;">Units</th>
              <th style="border:1px solid #350200; padding:8px;">Section</th>
              <th style="border:1px solid #350200; padding:8px;">Schedule</th>
              <th style="border:1px solid #350200; padding:8px;">Room</th>
              <th style="border:1px solid #350200; padding:8px;">Teacher</th>
            </tr>

            <tbody id="corScheduleList"></tbody>
          </table>
        </div>

        <br>

        <table style="width:100%; border-collapse:collapse; font-size:13px;">
          <tr>
            <td style="border:1px solid #350200; padding:8px;"><b>Total Subjects:</b> 6</td>
            <td style="border:1px solid #350200; padding:8px;"><b>Total Units:</b> 18</td>
            <td style="border:1px solid #350200; padding:8px;"><b>Assessment:</b> N/A</td>
          </tr>
        </table>

        <p style="text-align:center; color:#350200; font-size:12px; margin-top:15px;">
          This document contains student registration information from Hero Academia system.
        </p>

      </div>
    </div>

    <!-- GRADES -->
    <div id="grades" class="section">
      <div class="title">MY GRADES</div>

      <div class="table-scroll">
        <div class="table-container">
          <div class="table-header" style="grid-template-columns: repeat(4, 1fr);">
            <div>Code</div>
            <div>Subject</div>
            <div>Grade</div>
            <div>Status</div>
          </div>

          <div class="table-row" style="grid-template-columns: repeat(4, 1fr);">
            <div>ITCC46</div>
            <div>Information Management</div>
            <div>N/A</div>
            <div>Enrolled</div>
          </div>

          <div class="table-row" style="grid-template-columns: repeat(4, 1fr);">
            <div>ITCC47</div>
            <div>App Development</div>
            <div>N/A</div>
            <div>Enrolled</div>
          </div>

          <div class="table-row" style="grid-template-columns: repeat(4, 1fr);">
            <div>ITCC48</div>
            <div>Operating Systems</div>
            <div>N/A</div>
            <div>Enrolled</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
const schedules = [
  {no:'1', code:'ITCC46', course:'Information Management', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'M 7:00am-10:00am', room:'CISC R2', teacher:'Mr. Levi Ackerman', email:'levi@hero.edu', status:'Regular'},
  {no:'2', code:'ITCC47', course:'App Development', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'T 7:00am-10:00am', room:'CISC R3', teacher:'Ms. Hange Zoe', email:'hange@hero.edu', status:'Regular'},
  {no:'3', code:'ITCC48', course:'Operating Systems', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'W 7:00am-10:00am', room:'CISC R2', teacher:'Mr. Erwin Smith', email:'erwin@hero.edu', status:'Regular'},
  {no:'4', code:'IT53', course:'Routing and Switching', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'TH 7:00am-10:00am', room:'CISC R5', teacher:'', email:'', status:'Regular'},
  {no:'5', code:'IT54', course:'Web Systems and Tech', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'F 7:00am-10:00am', room:'CISC R2', teacher:'', email:'', status:'Regular'},
  {no:'6', code:'ITCC56', course:'Elementary Statistics and Probability', lec:'3', lab:'0', cu:'3', section:'<?= $student['course'] ?> <?= $student['year_level'] ?>', sched:'M 11:00am-1:00pm', room:'CISC R1', teacher:'', email:'', status:'Regular'}
];

function renderSchedule(list = schedules) {
  const container = document.getElementById("scheduleList");
  container.innerHTML = "";

  list.forEach(s => {
    container.innerHTML += `
      <div class="table-row table-grid">
        <div>${s.no}</div>
        <div>${s.code}</div>
        <div>${s.course}</div>
        <div>${s.lec}</div>
        <div>${s.lab}</div>
        <div>${s.cu}</div>
        <div>${s.section}</div>
        <div>${s.sched}</div>
        <div>${s.room}</div>
        <div>${s.teacher}</div>
        <div>${s.email}</div>
        <div>${s.status}</div>
      </div>
    `;
  });
}

function renderCOR() {
  const container = document.getElementById("corScheduleList");
  if (!container) return;

  container.innerHTML = "";

  schedules.forEach(s => {
    container.innerHTML += `
      <tr>
        <td style="border:1px solid #350200; padding:7px;">${s.no}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.code}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.course}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.cu}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.section}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.sched}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.room}</td>
        <td style="border:1px solid #350200; padding:7px;">${s.teacher}</td>
      </tr>
    `;
  });
}

function confirmLogout() {

    if(confirm("Are you sure you want to logout?")) {

        window.location.href = "logout.php";

    }

}

function searchSchedule(query) {
  const q = query.toLowerCase();

  const filtered = schedules.filter(s =>
    s.code.toLowerCase().includes(q) ||
    s.course.toLowerCase().includes(q) ||
    s.sched.toLowerCase().includes(q) ||
    s.room.toLowerCase().includes(q)
  );

  renderSchedule(filtered);
}

function showPage(pageId, btn) {
  document.querySelectorAll(".section").forEach(section => {
    section.classList.remove("active");
  });

  document.getElementById(pageId).classList.add("active");

  document.querySelectorAll(".nav-btn").forEach(b => {
    b.classList.remove("active-btn");
  });

  if (btn) {
    btn.classList.add("active-btn");
  }

  const searchBar = document.getElementById("searchBar");

  if (pageId === "schedule") {
    searchBar.style.display = "block";
  } else {
    searchBar.style.display = "none";
  }
}

renderSchedule();
renderCOR();
</script>

</body>
</html>