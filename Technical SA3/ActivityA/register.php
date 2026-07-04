<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}

$firstName = "";
$middleName = "";
$lastName = "";
$username = "";
$birthday = "";
$email = "";
$contactNumber = "";
$errorMessage = "";
$showResult = false;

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
        $showResult = true;
    }
}

$birthdayDisplay = $birthday ? date("F j, Y", strtotime($birthday)) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity A - Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card wide">
        <span class="tag-pill">· Registration</span>
        <div class="brand">
            <h1>My Personal Information</h1>
            <p>Fill in the details below to create your account</p>
        </div>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?php echo $errorMessage; ?></div>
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

        <?php if ($showResult): ?>
            <div class="result-box">
                <h3>Registration Result</h3>
                <p>Full Name: <span><?php echo "$firstName $middleName $lastName"; ?></span></p>
                <p>Username: <span><?php echo $username; ?></span></p>
                <p>Password: <span><?php echo htmlspecialchars($password); ?></span></p>
                <p>Birthday: <span><?php echo $birthdayDisplay; ?></span></p>
                <p>Email: <span><?php echo $email; ?></span></p>
                <p>Contact Number: <span><?php echo $contactNumber; ?></span></p>
            </div>
        <?php endif; ?>

        <div class="switch-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
