<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Info – POST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$firstname   = '';
$middlename  = '';
$lastname    = '';
$dob         = '';
$address     = '';
$submitted   = false;
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $submitted  = true;
    $firstname  = htmlspecialchars($_POST['firstname']);
    $middlename = htmlspecialchars($_POST['middlename']);
    $lastname   = htmlspecialchars($_POST['lastname']);
    $dob        = htmlspecialchars($_POST['dob']);
    $address    = htmlspecialchars($_POST['address']);
}
?>
 
<div class="page-header">
    <h1>Personal Information Form</h1>
    <p>Activity 1 &mdash; Using <strong>$_POST</strong> <span class="badge">POST</span></p>
</div>
 
<nav class="top-nav">
    <a href="act1_get.php">Activity 1 – GET</a>
    <a href="act1_post.php" class="active">Activity 1 – POST</a>
    <a href="act2_cookies.php">Activity 2 – Cookies</a>
    <a href="act3_FavoriteColor.php">Activity 3 – Colors</a>
</nav>
 
<div class="card">
    <h2>Enter Your Details</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
 
        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" id="firstname" name="firstname"
                   value="<?php echo $firstname; ?>" placeholder="e.g. Juan">
        </div>
 
        <div class="form-group">
            <label for="middlename">Middle Name</label>
            <input type="text" id="middlename" name="middlename"
                   value="<?php echo $middlename; ?>" placeholder="e.g. Santos">
        </div>
 
        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname" name="lastname"
                   value="<?php echo $lastname; ?>" placeholder="e.g. Dela Cruz">
        </div>
 
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob"
                   value="<?php echo $dob; ?>">
        </div>
 
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address"
                   value="<?php echo $address; ?>" placeholder="e.g. Manila, Philippines">
        </div>
 
        <button type="submit" name="submit" class="btn-submit">Submit</button>
    </form>
</div>
 
<?php if ($submitted): ?>
<div class="result-box">
    <h2>Submitted Information </h2>
 
    <div class="result-item">
        <span class="result-label">First Name:</span>
        <span class="result-value"><?php echo $firstname !== '' ? $firstname : '<em>Not provided</em>'; ?></span>
    </div>
    <div class="result-item">
        <span class="result-label">Middle Name:</span>
        <span class="result-value"><?php echo $middlename !== '' ? $middlename : '<em>Not provided</em>'; ?></span>
    </div>
    <div class="result-item">
        <span class="result-label">Last Name:</span>
        <span class="result-value"><?php echo $lastname !== '' ? $lastname : '<em>Not provided</em>'; ?></span>
    </div>
    <div class="result-item">
        <span class="result-label">Date of Birth:</span>
        <span class="result-value"><?php echo $dob !== '' ? date('F j, Y', strtotime($dob)) : '<em>Not provided</em>'; ?></span>
    </div>
    <div class="result-item">
        <span class="result-label">Address:</span>
        <span class="result-value"><?php echo $address !== '' ? $address : '<em>Not provided</em>'; ?></span>
    </div>
</div>
<?php endif; ?>
 
 
 
</body>
</html>
 