
<?php
session_start();

$name = $_COOKIE["name"] ?? "No name entered";
$dob = $_SESSION["dob"] ?? "No date of birth entered";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Name Wk 5 Performance Assessment</title>
</head>
<body>

    <h1>Data Display</h1>

    <p>Name: <?php echo htmlspecialchars($name); ?></p>

    <p>Date of Birth: <?php echo htmlspecialchars($dob); ?></p>

    <br>

    <a href="data_entry.php">Return to Data Entry Page</a>

</body>
</html>
