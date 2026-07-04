<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}

$validUsername = "admin";
$validPassword = "admin123";

$errorMessage = "";

$savedUsername = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : "";
$savedPassword = isset($_COOKIE['remember_password']) ? $_COOKIE['remember_password'] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $rememberMe = isset($_POST['remember_me']);

    if ($rememberMe) {
        setcookie("remember_username", $username, time() + (7 * 24 * 60 * 60));
        setcookie("remember_password", $password, time() + (7 * 24 * 60 * 60));
    } else {
        setcookie("remember_username", "", time() - 3600);
        setcookie("remember_password", "", time() - 3600);
    }

    if ($username === $validUsername && $password === $validPassword) {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        $errorMessage = "Invalid username or password";
        $savedUsername = $username;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity A - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card">
        <span class="tag-pill">Login</span>
        <div class="brand">
            <h1>Welcome Back</h1>
            <p>Login to continue</p>
        </div>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="field-grid single">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($savedUsername); ?>" required>
                </div>
            </div>
            <div class="field-grid single">
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($savedPassword); ?>" required>
                </div>
            </div>
            <div class="checkbox-row">
                <input type="checkbox" id="remember_me" name="remember_me" <?php echo $savedUsername ? "checked" : ""; ?>>
                <label for="remember_me">Remember me</label>
            </div>

            <div class="bottom-bar bottom-bar-end">
                <button type="submit" class="btn-pill">Login →</button>
            </div>
        </form>

        <div class="switch-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>
