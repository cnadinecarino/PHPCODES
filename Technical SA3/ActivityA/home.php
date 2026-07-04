<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
$initial = strtoupper(substr($username, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity A - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card dashboard">
        <div class="avatar"><?php echo $initial; ?></div>
        <h2>Welcome, <?php echo $username; ?>!</h2>
        <p>You are logged in. This page is protected by your active session.</p>
        <a href="logout.php" class="btn-pill danger">Logout</a>
    </div>
</body>
</html>
