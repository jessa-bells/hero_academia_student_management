<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "hero_academia_updated";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
