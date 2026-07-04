<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity B - Welcome</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card dashboard">
        <span class="tag-pill">Activity B</span>
        <h2>PHP &amp; MySQL Account System</h2>
        <p>Choose an option to continue</p>
        <div class="nav-links">
            <a href="register.php" class="btn-pill">Register</a>
            <a href="login.php" class="btn-pill">Login</a>
        </div>
    </div>
</body>
</html>
