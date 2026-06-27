<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dog_db";
 
$conn = mysqli_connect($servername, $username, $password, $dbname);
 
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
 
$sql = "SELECT * FROM dogs";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p class="page-title"> Dog Marathon Registration </p>
    <div class="container">
        <h1>Dog Records</h1>
 
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Color</th>
                    <th>Height (cm)</th>
                    <th>Weight (kg)</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["name"]; ?></td>
                        <td><?php echo $row["breed"]; ?></td>
                        <td><?php echo $row["age"]; ?></td>
                        <td><?php echo $row["address"]; ?></td>
                        <td><?php echo $row["color"]; ?></td>
                        <td><?php echo $row["height"]; ?></td>
                        <td><?php echo $row["weight"]; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-records">No records found.</p>
        <?php endif; ?>
 
        <a class="nav-link" href="DogRegister.php">&larr; Back to Register</a>
    </div>
</body>
</html>
 
<?php mysqli_close($conn); ?>
 