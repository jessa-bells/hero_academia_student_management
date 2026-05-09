<?php
session_start(); include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit(); }
$id=(int)($_GET['id'] ?? 0); $teacher=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM teachers WHERE teacher_id=$id"));
if(!$teacher){ die('Teacher not found'); }
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Teacher Profile</title><link rel="stylesheet" href="operational.css"><link href="https://fonts.googleapis.com/css2?family=Jacques+Francois+Shadow&display=swap" rel="stylesheet"></head><body>
<div class="navbar"><div class="nav-left"><img src="logo.png" class="logo"><div class="nav-links"><a href="dashboard.php">Back to Dashboard</a></div></div><div class="profile"><img src="icon.jpeg" class="icon"><div class="nav-links"><a href="logout.php">Logout</a></div></div></div>
<div class="container"><div class="sidebar"><img src="icon.jpeg" class="profile_icon" style="width:150px;height:150px;object-fit:cover;border-radius:40%;display:block;margin:0 auto 5px;"><div class="menu-item active">Teacher Profile</div></div><div class="main"><div class="section active"><div class="title">TEACHER PROFILE</div><div class="upper-table" style="padding:25px;line-height:2;font-size:18px;"><b>Name:</b> <?= htmlspecialchars($teacher['fullname']) ?><br><b>Courses Handled:</b> <?= htmlspecialchars($teacher['courses_handled']) ?><br><b>Classes Handled:</b> <?= htmlspecialchars($teacher['classes_handled']) ?><br><b>Rank:</b> <?= htmlspecialchars($teacher['rank_name']) ?><br><b>Contact:</b> <?= htmlspecialchars($teacher['contact']) ?><br><b>Status:</b> <?= htmlspecialchars($teacher['status']) ?></div><br><a href="dashboard.php"><button class="add-btn">Back</button></a></div></div></div>
</body></html>
