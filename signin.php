<?php
session_start();
include 'db.php';

$message = '';

if (isset($_POST['register'])) {
    $school_id = trim($_POST['school_id']);
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $birthdate = $_POST['birthdate'];
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact_number']);
    $year = (int)$_POST['year_level'];
    $course = trim($_POST['course']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Password and Confirm Password must be the same.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO students(school_id,fname,lname,birthdate,email,password,contact_number,year_level,course,status) VALUES(?,?,?,?,?,?,?,?,?,'Active')");
        mysqli_stmt_bind_param($stmt, "sssssssis", $school_id, $fname, $lname, $birthdate, $email, $password, $contact, $year, $course);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful. You can now login.";
        } else {
            $message = "Registration failed. Student ID or email may already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>
<link rel="stylesheet" href="sign in page.css">
<link href="https://fonts.googleapis.com/css2?family=Jacques+Francois+Shadow&display=swap" rel="stylesheet">
</head>

<body>

<section class="login-section">

    <img src="logo.png" alt="Logo" class="logo">
    <h1>HERO ACADEMIA</h1>

    <div class="login-box register-box">

        <h2>STUDENT REGISTER</h2>

        <?php if($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" onsubmit="return validatePassword();">

            <input type="text" name="school_id" pattern="\d*" inputmode="numeric" placeholder="Student ID" required>

            <div class="name-row">
                <input type="text" name="fname" placeholder="First Name" required>
                <input type="text" name="lname" placeholder="Last Name" required>
            </div>

            <input type="date" name="birthdate" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="text" name="contact_number"
                pattern="[0-9]{11}"
                maxlength="11"
                inputmode="numeric"
                placeholder="Contact Number"
                title="Must be exactly 11 digits"
            required>

            <select name="year_level" required>
                <option value="">Select Year Level</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>

            <select name="course" required>
                <option value="">Select Course</option>
                <option value="BSCE">BSCE</option>
                <option value="BSEE">BSEE</option>
                <option value="BSABE">BSABE</option>
            </select>

            <input type="password" name="password" id="password" placeholder="Password" required>

            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

            <button type="submit" name="register">REGISTER</button>

        </form>

        <h5>Already registered? <a href="login.php" class="forgot-link">Login here.</a></h5>

    </div>

    <div class="corner top-right"></div>
    <div class="corner bottom-left"></div>

</section>

<script>
function validatePassword() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    if (password !== confirmPassword) {
        alert("Password and Confirm Password must be the same.");
        return false;
    }

    return true;
}
</script>

</body>
</html>