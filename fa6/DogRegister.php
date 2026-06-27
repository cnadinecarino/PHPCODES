<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dog_db";
 
$success = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
 
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
 
    $name    = $_POST["name"];
    $breed   = $_POST["breed"];
    $age     = $_POST["age"];
    $address = $_POST["address"];
    $color   = $_POST["color"];
    $height  = $_POST["height"];
    $weight  = $_POST["weight"];
 
    $sql = "INSERT INTO dogs (name, breed, age, address, color, height, weight)
            VALUES ('$name', '$breed', '$age', '$address', '$color', '$height', '$weight')";
 
    if (mysqli_query($conn, $sql)) {
        $success = "Dog record saved successfully!";
    } else {
        $success = "Error: " . mysqli_error($conn);
    }
 
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p class="page-title"> Dog Marathon Registration </p>
    <div class="container">
        <h1>Dog Register</h1>
 
        <?php if ($success != ""): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
 
        <form method="POST" action="DogRegister.php">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="breed">Breed</label>
                <input type="text" id="breed" name="breed" required>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="color">Color</label>
                <input type="text" id="color" name="color" required>
            </div>
            <div class="form-group">
                <label for="height">Height (cm)</label>
                <input type="number" id="height" name="height" required>
            </div>
            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight" required>
            </div>
            <button type="submit">Save</button>
        </form>
 
        <a class="nav-link" href="DogView.php">View All Records &rarr;</a>
    </div>
</body>
</html>
 