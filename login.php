<?php
session_start();
include("db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === "admin@hero.edu" && $password === "password123") {
        $_SESSION['admin'] = true;
        $_SESSION['admin_email'] = $email;
        header("Location: dashboard.php");
        exit();
    }

    if (str_ends_with($email, "@gmail.com")) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE email=? AND password=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $email, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $student = mysqli_fetch_assoc($result);
            $_SESSION['student_id'] = $student['student_id'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $error = "Invalid student account. Please register first.";
        }
    } else {
        $error = "Invalid login. Admin uses admin@hero.edu. Students must use @gmail.com.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="(2)login page.css">
    <link href="https://fonts.googleapis.com/css2?family=Jacques+Francois+Shadow&display=swap" rel="stylesheet">
</head>
<body>
<section class="login-section">
    <img src="logo.png" alt="Logo" class="logo">
    <h1>HERO ACADEMIA</h1>
    <div class="login-box">
        <h2>LOGIN</h2>
        <?php if (!empty($error)): ?>
            <p style="color:red;font-family:Arial;font-weight:bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <br>
            <button type="submit" name="login">LOGIN</button>
        </form>
        <h5>No account yet? <a href="signin.php" class="forgot-link">Register here.</a></h5>
    </div>
    <div class="corner top-right"></div>
    <div class="corner bottom-left"></div>
</section>
</body>
</html>
