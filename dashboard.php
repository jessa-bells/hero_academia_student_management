<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");
$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY teacher_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher's Dashboard</title>
<link rel="stylesheet" href="operational.css">
<link href="https://fonts.googleapis.com/css2?family=Jacques+Francois+Shadow&display=swap" rel="stylesheet">
</head>

<body>

<div class="navbar">
    <div class="nav-left">
        <img src="logo.png" alt="Logo" class="logo">
        <div class="nav-links"><a href="aboutusOnly.html">About us</a></div>
        <input type="text" class="search-bar" placeholder="Search" onkeyup="searchRows(this.value)">
    </div>

    <div class="nav-links" style="margin-right:20px;">
        <a href="#" onclick="confirmLogout()">Logout</a>
    </div>
</div>

<div class="container">

    <div class="sidebar">
        <div class="menu-item" onclick="showSection('teacher', this)">List of Teachers</div>
        <div class="menu-item active" onclick="showSection('student', this)">Student Management</div>
        <div class="menu-item" onclick="showSection('announcement', this)">Announcement</div>
    </div>

    <div class="main">

        <!-- STUDENT MANAGEMENT -->
        <div id="student" class="section active">
            <div class="title">HERO ACADEMIA STUDENTS</div>

            <div class="upper-table">
                <div class="upper-table-header">
                    <div>SCHOOL ID</div>
                    <div>SMS</div>
                    <div>PROVINCE</div>
                    <div>MUNICIPALITY</div>
                    <div>NATION</div>
                    <div>TYPE</div>
                    <div></div>
                </div>
            </div>

            <div class="lower-table">
                <div class="upper-table-header">
                    <div>133527</div>
                    <div>+63935732395</div>
                    <div>Eden Garden</div>
                    <div>Fiore</div>
                    <div>Philippines</div>
                    <div>Senior High School</div>
                    <div></div>
                </div>
            </div>

            <br>

            <button class="add-btn" onclick="openStudentModal()">+ Add Student</button>

            <div class="table-container">
                <div class="table-header student-grid">
                    <div>ID</div>
                    <div>First Name</div>
                    <div>Last Name</div>
                    <div>Birthdate</div>
                    <div>Email</div>
                    <div>Contact Number</div>
                    <div>Year Level</div>
                    <div>Course</div>
                    <div>Status</div>
                    <div>Actions</div>
                </div>

                <div id="studentList">
                    <?php if ($students && mysqli_num_rows($students) > 0): ?>
                        <?php while($s = mysqli_fetch_assoc($students)): ?>
                            <div class="table-row student-grid searchable">
                                <div><?= htmlspecialchars($s['school_id']) ?></div>
                                <div><?= htmlspecialchars($s['fname']) ?></div>
                                <div><?= htmlspecialchars($s['lname']) ?></div>
                                <div><?= htmlspecialchars($s['birthdate']) ?></div>
                                <div><?= htmlspecialchars($s['email']) ?></div>
                                <div><?= htmlspecialchars($s['contact_number']) ?></div>
                                <div><?= htmlspecialchars($s['year_level']) ?></div>
                                <div><?= htmlspecialchars($s['course']) ?></div>
                                <div>
                                    <span style="color:<?= $s['status']=='Active'?'green':'red' ?>;font-weight:bold;">
                                        <?= htmlspecialchars($s['status']) ?>
                                    </span>
                                </div>
                                <div class="actions">
                                    <span onclick='editStudent(<?= json_encode($s) ?>)'>Edit</span>
                                    <span onclick="location.href='student_action.php?type=student&action=toggle&id=<?= $s['student_id'] ?>'">Toggle</span>
                                    <span onclick="if(confirm('Delete this student?')) location.href='student_action.php?type=student&action=delete&id=<?= $s['student_id'] ?>'">Delete</span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="padding:15px;">No students yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- TEACHER LIST -->
        <div id="teacher" class="section">
            <div class="title">LIST OF TEACHERS</div>
            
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
        <div>133527</div>
        <div>+63935732395</div>
        <div>Eden Garden</div>
        <div>Fiore</div>
        <div>Philippines</div>
        <div>Senior High School</div>
    </div>
</div>

<br>
            <button class="add-btn" onclick="openTeacherModal()">+ Add Teacher</button>

            <div class="table-container">
                <div class="table-header teacher-grid">
                    <div>Name</div>
                    <div>Courses Handled</div>
                    <div>Classes Handled</div>
                    <div>Rank</div>
                    <div>Contact</div>
                    <div>Actions</div>
                </div>

                <div id="teacherList">
                    <?php if ($teachers && mysqli_num_rows($teachers) > 0): ?>
                        <?php while($t = mysqli_fetch_assoc($teachers)): ?>
                            <div class="table-row teacher-grid searchable">
                                <div><?= htmlspecialchars($t['fullname']) ?></div>
                                <div><?= htmlspecialchars($t['courses_handled']) ?></div>
                                <div><?= htmlspecialchars($t['classes_handled']) ?></div>
                                <div><?= htmlspecialchars($t['rank_name']) ?></div>
                                <div><?= htmlspecialchars($t['contact']) ?></div>
                                <div class="actions">
                                    <span onclick="location.href='teacher_profile.php?id=<?= $t['teacher_id'] ?>'">View</span>
                                    <span onclick='editTeacher(<?= json_encode($t) ?>)'>Edit</span>
                                    <span onclick="if(confirm('Delete this teacher?')) location.href='student_action.php?type=teacher&action=delete&id=<?= $t['teacher_id'] ?>'">Delete</span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="padding:15px;">No teachers yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ANNOUNCEMENT -->
        <div id="announcement" class="section">
            <div class="title">ANNOUNCEMENTS</div>
            <p style="text-align:center;">No announcements yet.</p>
        </div>

    </div>
</div>

<!-- STUDENT MODAL -->
<div class="modal" id="studentModal">
    <div class="modal-content">
        <h3 id="studentTitle">Add Student</h3>

        <form method="POST" action="student_action.php">

            <input type="hidden" name="type" value="student">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="student_id" id="student_id">

            <input type="text" name="school_id" id="school_id" placeholder="Student ID" required>

            <input type="text" name="fname" id="fname" placeholder="First Name" required>

            <input type="text" name="lname" id="lname" placeholder="Last Name" required>

            <input type="date" name="birthdate" id="birthdate" required>

            <input type="email" name="email" id="email" placeholder="Email" required>

            <input type="password" name="password" id="password" placeholder="Password" required>

            <input type="text"
                   name="contact_number"
                   id="contact_number"
                   pattern="[0-9]{11}"
                   maxlength="11"
                   inputmode="numeric"
                   placeholder="Contact Number"
                   title="Must be exactly 11 digits"
                   required>

            <select name="year_level" id="year_level" required>
                <option value="">Select Year Level</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>

            <select name="course" id="course" required>
                <option value="">Select Course</option>
                <option value="BSCE">BSCE</option>
                <option value="BSEE">BSEE</option>
                <option value="BSABE">BSABE</option>
            </select>

            <div class="modal-buttons">
                <button class="save-modal-btn" type="submit">Save</button>
                <button class="cancel-modal-btn" type="button" onclick="closeModal('studentModal')">Cancel</button>
            </div>

        </form>
    </div>
</div>

<!-- TEACHER MODAL -->
<div class="modal" id="teacherModal">
    <div class="modal-content">
        <h3 id="teacherTitle">Add Teacher</h3>

        <form method="POST" action="student_action.php">

            <input type="hidden" name="type" value="teacher">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="teacher_id" id="teacher_id">

            <input type="text" name="fullname" id="fullname" placeholder="Teacher's Name" required>

            <select name="courses_handled" id="courses_handled" required>
                <option value="">Select Course</option>
                <option value="BSCE">BSCE</option>
                <option value="BSEE">BSEE</option>
                <option value="BSABE">BSABE</option>
            </select>

            <input type="text" name="classes_handled" id="classes_handled" placeholder="Classes Handled" required>

            <select name="rank_name" id="rank_name" required>
                <option value="">Select Rank</option>
                <option value="Professor">Professor</option>
                <option value="Associate Professor">Associate Professor</option>
                <option value="Assistant Professor">Assistant Professor</option>
                <option value="Lecturer">Lecturer</option>
                <option value="Instructor">Instructor</option>
            </select>

            <input type="text" name="contact" id="teacher_contact" placeholder="Contact" required>

            <div class="modal-buttons">
                <button class="save-modal-btn" type="submit">Save</button>
                <button class="cancel-modal-btn" type="button" onclick="closeModal('teacherModal')">Cancel</button>
            </div>

        </form>
    </div>
</div>

<script>
function showSection(sectionId, element){
    document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');

    document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
    element.classList.add('active');
}

function closeModal(id){
    document.getElementById(id).style.display = 'none';
}

function openStudentModal(){
    document.getElementById('studentTitle').innerText = 'Add Student';

    document.getElementById('student_id').value = '';
    document.getElementById('school_id').value = '';
    document.getElementById('fname').value = '';
    document.getElementById('lname').value = '';
    document.getElementById('birthdate').value = '';
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';
    document.getElementById('contact_number').value = '';
    document.getElementById('year_level').value = '';
    document.getElementById('course').value = '';

    document.getElementById('studentModal').style.display = 'flex';
}

function editStudent(s){
    document.getElementById('studentTitle').innerText = 'Edit Student';

    document.getElementById('student_id').value = s.student_id || '';
    document.getElementById('school_id').value = s.school_id || '';
    document.getElementById('fname').value = s.fname || '';
    document.getElementById('lname').value = s.lname || '';
    document.getElementById('birthdate').value = s.birthdate || '';
    document.getElementById('email').value = s.email || '';
    document.getElementById('password').value = s.password || '';
    document.getElementById('contact_number').value = s.contact_number || '';
    document.getElementById('year_level').value = s.year_level || '';
    document.getElementById('course').value = s.course || '';

    document.getElementById('studentModal').style.display = 'flex';
}

function openTeacherModal(){
    document.getElementById('teacherTitle').innerText = 'Add Teacher';

    document.getElementById('teacher_id').value = '';
    document.getElementById('fullname').value = '';
    document.getElementById('courses_handled').value = '';
    document.getElementById('classes_handled').value = '';
    document.getElementById('rank_name').value = '';
    document.getElementById('teacher_contact').value = '';

    document.getElementById('teacherModal').style.display = 'flex';
}

function editTeacher(t){
    document.getElementById('teacherTitle').innerText = 'Edit Teacher';

    document.getElementById('teacher_id').value = t.teacher_id || '';
    document.getElementById('fullname').value = t.fullname || '';
    document.getElementById('courses_handled').value = t.courses_handled || '';
    document.getElementById('classes_handled').value = t.classes_handled || '';
    document.getElementById('rank_name').value = t.rank_name || '';
    document.getElementById('teacher_contact').value = t.contact || '';

    document.getElementById('teacherModal').style.display = 'flex';
}

function searchRows(q){
    q = q.toLowerCase();

    document.querySelectorAll('.section.active .searchable').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? 'grid' : 'none';
    });
}

function confirmLogout(){
    if(confirm("Are you sure you want to logout?")){
        window.location.href = "logout.php";
    }
}
</script>

</body>
</html>