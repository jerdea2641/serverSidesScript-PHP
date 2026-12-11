
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $dob = $_POST["dob"];

    setcookie("name", $name, time() + (86400 * 30), "/");
    $_SESSION["dob"] = $dob;

    header("Location: data_entry.php");
    exit();
}

$storedName = $_COOKIE["name"] ?? "";
$storedDOB = $_SESSION["dob"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Name Wk 5 Performance Assessment</title>
</head>
<body>

    <h1>Store your name in a cookie and birthdate in the Session</h1>

    <form method="POST" action="data_entry.php">

        <label>Name:</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($storedName); ?>">

        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="dob"
        value="<?php echo htmlspecialchars($storedDOB); ?>">

        <br><br>

        <input type="submit" value="Submit">

    </form>

    <br>

    <a href="data_display.php">Go to Data Display Page</a>

</body>
</html>
