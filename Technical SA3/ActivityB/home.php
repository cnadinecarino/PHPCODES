<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = require "db_connect.php";

$userId = $_SESSION['user_id'];
$errorMessage = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $reenterPassword = $_POST['reenter_password'];

    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userCheck = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!password_verify($currentPassword, $userCheck['password'])) {
        $errorMessage = "Current password is not the same with the old password";
    } elseif ($newPassword !== $reenterPassword) {
        $errorMessage = "New password and Re-Enter new password should be the same";
    } else {
        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($updateStmt, "si", $newHashedPassword, $userId);

        if (mysqli_stmt_execute($updateStmt)) {
            $successMessage = "Your password has been reset successfully.";
        } else {
            $errorMessage = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($updateStmt);
    }
}

$stmt = mysqli_prepare($conn, "SELECT first_name, middle_name, last_name, username, birthday, email, contact_number FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$fullName = htmlspecialchars($user['first_name'] . " " . $user['middle_name'] . " " . $user['last_name']);
$birthdayDisplay = date("F j, Y", strtotime($user['birthday']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity B - User Information Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card wide">
        <div class="topbar">
            <div>
                <span class="tag-pill">· Account</span>
                <h1>User Information Form</h1>
            </div>
            <a href="logout.php" class="logout-link">Log-out</a>
        </div>

        <div class="field-grid">
            <div class="field readonly">
                <label>Full Name</label>
                <input type="text" value="<?php echo $fullName; ?>" readonly>
            </div>
            <div class="field readonly">
                <label>Username</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
            </div>
        </div>
        <div class="field-grid">
            <div class="field readonly">
                <label>Birthday</label>
                <input type="text" value="<?php echo $birthdayDisplay; ?>" readonly>
            </div>
            <div class="field readonly">
                <label>Email</label>
                <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
            </div>
        </div>
        <div class="field-grid single">
            <div class="field readonly">
                <label>Contact Number</label>
                <input type="text" value="<?php echo htmlspecialchars($user['contact_number']); ?>" readonly>
            </div>
        </div>

        <div class="divider"></div>

        <h3 class="section-title">Reset Password</h3>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
            <div class="alert alert-success"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <form method="POST" action="home.php">
            <div class="field-grid single">
                <div class="field">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
            </div>
            <div class="field-grid">
                <div class="field">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <div class="field">
                    <label for="reenter_password">Re-Enter New Password</label>
                    <input type="password" id="reenter_password" name="reenter_password" required>
                </div>
            </div>

            <div class="bottom-bar bottom-bar-end">
                <button type="submit" class="btn-pill">Reset Password →</button>
            </div>
        </form>
    </div>
</body>
</html>
