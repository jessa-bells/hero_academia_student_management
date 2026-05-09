<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit(); }
$type = $_POST['type'] ?? $_GET['type'] ?? '';
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($type === 'student') {
    if ($action === 'save') {
        $id = $_POST['student_id'] ?? '';
        $school_id=$_POST['school_id']; $fname=$_POST['fname']; $lname=$_POST['lname']; $birthdate=$_POST['birthdate']; $email=$_POST['email']; $password=$_POST['password']; $contact=$_POST['contact_number']; $year=(int)$_POST['year_level']; $course=$_POST['course'];
        if ($id) {
            $stmt=mysqli_prepare($conn,"UPDATE students SET school_id=?,fname=?,lname=?,birthdate=?,email=?,password=?,contact_number=?,year_level=?,course=? WHERE student_id=?");
            mysqli_stmt_bind_param($stmt,"sssssssisi",$school_id,$fname,$lname,$birthdate,$email,$password,$contact,$year,$course,$id);
        } else {
            $stmt=mysqli_prepare($conn,"INSERT INTO students(school_id,fname,lname,birthdate,email,password,contact_number,year_level,course,status) VALUES(?,?,?,?,?,?,?,?,?,'Active')");
            mysqli_stmt_bind_param($stmt,"sssssssis",$school_id,$fname,$lname,$birthdate,$email,$password,$contact,$year,$course);
        }
        mysqli_stmt_execute($stmt);
    } elseif ($action === 'delete') {
        $id=(int)$_GET['id']; mysqli_query($conn,"DELETE FROM students WHERE student_id=$id");
    } elseif ($action === 'toggle') {
        $id=(int)$_GET['id']; mysqli_query($conn,"UPDATE students SET status=IF(status='Active','Inactive','Active') WHERE student_id=$id");
    }
}

if ($type === 'teacher') {
    if ($action === 'save') {
        $id = $_POST['teacher_id'] ?? '';
        $name=$_POST['fullname']; $courses=$_POST['courses_handled']; $classes=$_POST['classes_handled']; $rank=$_POST['rank_name']; $contact=$_POST['contact'];
        if ($id) {
            $stmt=mysqli_prepare($conn,"UPDATE teachers SET fullname=?,courses_handled=?,classes_handled=?,rank_name=?,contact=? WHERE teacher_id=?");
            mysqli_stmt_bind_param($stmt,"sssssi",$name,$courses,$classes,$rank,$contact,$id);
        } else {
            $stmt=mysqli_prepare($conn,"INSERT INTO teachers(fullname,courses_handled,classes_handled,rank_name,contact,status) VALUES(?,?,?,?,?,'Active')");
            mysqli_stmt_bind_param($stmt,"sssss",$name,$courses,$classes,$rank,$contact);
        }
        mysqli_stmt_execute($stmt);
    } elseif ($action === 'delete') {
        $id=(int)$_GET['id']; mysqli_query($conn,"DELETE FROM teachers WHERE teacher_id=$id");
    } elseif ($action === 'toggle') {
        $id=(int)$_GET['id']; mysqli_query($conn,"UPDATE teachers SET status=IF(status='Active','Inactive','Active') WHERE teacher_id=$id");
    }
}
header('Location: dashboard.php');
exit();
?>
