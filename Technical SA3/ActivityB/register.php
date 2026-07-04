<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}

$conn = require "db_connect.php";

$firstName = "";
$middleName = "";
$lastName = "";
$username = "";
$birthday = "";
$email = "";
$contactNumber = "";
$errorMessage = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = htmlspecialchars($_POST['first_name']);
    $middleName = htmlspecialchars($_POST['middle_name']);
    $lastName = htmlspecialchars($_POST['last_name']);
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $birthday = $_POST['birthday'];
    $email = htmlspecialchars($_POST['email']);
    $contactNumber = htmlspecialchars($_POST['contact_number']);

    if ($password !== $confirmPassword) {
        $errorMessage = "Password and Confirm Password are not the same";
    } else {
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($checkStmt, "s", $username);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $errorMessage = "Username already exists. Please choose another one.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = mysqli_prepare($conn, "INSERT INTO users (first_name, middle_name, last_name, username, password, birthday, email, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($insertStmt, "ssssssss", $firstName, $middleName, $lastName, $username, $hashedPassword, $birthday, $email, $contactNumber);

            if (mysqli_stmt_execute($insertStmt)) {
                $successMessage = "Registration successful! You may now log in.";
                $firstName = $middleName = $lastName = $username = $birthday = $email = $contactNumber = "";
            } else {
                $errorMessage = "Something went wrong. Please try again.";
            }
            mysqli_stmt_close($insertStmt);
        }
        mysqli_stmt_close($checkStmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity B - Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card wide">
        <span class="tag-pill">· Registration</span>
        <div class="brand">
            <h1>My Personal Information</h1>
            <p>Your data will be saved in the database</p>
        </div>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
            <div class="alert alert-success"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="field-grid">
                <div class="field">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo $firstName; ?>" required>
                </div>
                <div class="field">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo $lastName; ?>" required>
                </div>
            </div>
            <div class="field-grid single">
                <div class="field">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name" value="<?php echo $middleName; ?>" required>
                </div>
            </div>
            <div class="field-grid">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo $username; ?>" required>
                </div>
                <div class="field">
                    <label for="birthday">Birthday</label>
                    <input type="date" id="birthday" name="birthday" value="<?php echo $birthday; ?>" required>
                </div>
            </div>
            <div class="field-grid">
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </div>
            <div class="field-grid">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
                </div>
                <div class="field">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" value="<?php echo $contactNumber; ?>" required>
                </div>
            </div>

            <div class="bottom-bar bottom-bar-end">
                <button type="submit" class="btn-pill">Submit →</button>
            </div>
        </form>

        <div class="switch-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
