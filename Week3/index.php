<?php
// Connect to Database
$hostname = "localhost";
$username = "ecpi_user";
$password = "Password1";
$dbname = "sdc310_wk3pa";

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>


<?php
// Initialize variables
$id = 0;
$name = "";
$dob = "";
$color = "";
$place = "";
$nickname = "";
$edit = false;
$message = "";

// Determine operation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST['action'] ?? '';

    if ($action == "add") {
        $sql = "INSERT INTO personal_info
        (Name, DOB, FavoriteColor, FavoritePlace, Nickname)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss",
            $_POST['name'], $_POST['dob'], $_POST['color'],
            $_POST['place'], $_POST['nickname']);

        mysqli_stmt_execute($stmt);
        $message = "Information added successfully!";
    }

    elseif ($action == "edit") {
        $id = $_POST['id'];

        $stmt = mysqli_prepare($conn,
            "SELECT * FROM personal_info WHERE ID = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $resultEdit = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($resultEdit);

        if ($row) {
            $name = $row['Name'];
            $dob = $row['DOB'];
            $color = $row['FavoriteColor'];
            $place = $row['FavoritePlace'];
            $nickname = $row['Nickname'];
            $edit = true;
        }
    }

    elseif ($action == "update") {
        $id = $_POST['id'];

        $stmt = mysqli_prepare($conn,
            "UPDATE personal_info SET Name=?, DOB=?,
            FavoriteColor=?, FavoritePlace=?, Nickname=?
            WHERE ID=?");

        mysqli_stmt_bind_param($stmt, "sssssi",
            $_POST['name'], $_POST['dob'], $_POST['color'],
            $_POST['place'], $_POST['nickname'], $id);

        mysqli_stmt_execute($stmt);
        $message = "Information updated successfully!";
    }

    elseif ($action == "delete") {
        $id = $_POST['id'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM personal_info WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $message = "Information deleted successfully!";
    }
}

// Get stored information
$result = mysqli_query($conn, "SELECT * FROM personal_info");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Jeremy Dean Wk 3 Performance Assessment</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 10px; }
        th { background-color: lightskyblue; }
        input { padding: 7px; margin: 5px; }
    </style>
</head>
<body>

<h1>Jeremy Dean Wk 3 Performance Assessment</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<h2>Stored Personal Information</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Date of Birth</th>
    <th>Favorite Color</th>
    <th>Favorite Place To Visit</th>
    <th>Nickname</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?php echo $row['ID']; ?></td>
    <td><?php echo htmlspecialchars($row['Name']); ?></td>
    <td><?php echo $row['DOB']; ?></td>
    <td><?php echo htmlspecialchars($row['FavoriteColor']); ?></td>
    <td><?php echo htmlspecialchars($row['FavoritePlace']); ?></td>
    <td><?php echo htmlspecialchars($row['Nickname']); ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="id"
                value="<?php echo $row['ID']; ?>">

            <button name="action" value="edit">Edit</button>
            <button name="action" value="delete"
                onclick="return confirm('Delete this record?');">
                Delete
            </button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<h2><?php echo $edit ? "Update Information" : "Add Personal Information"; ?></h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <p>Name:
        <input type="text" name="name" required
            value="<?php echo htmlspecialchars($name); ?>">
    </p>

    <p>Date of Birth:
        <input type="date" name="dob" required
            value="<?php echo htmlspecialchars($dob); ?>">
    </p>

    <p>Favorite Color:
        <input type="text" name="color" required
            value="<?php echo htmlspecialchars($color); ?>">
    </p>

    <p>Favorite Place To Visit:
        <input type="text" name="place" required
            value="<?php echo htmlspecialchars($place); ?>">
    </p>

    <p>Nickname:
        <input type="text" name="nickname" required
            value="<?php echo htmlspecialchars($nickname); ?>">
    </p>

    <?php if ($edit): ?>
        <button name="action" value="update">Update Information</button>
    <?php else: ?>
        <button name="action" value="add">Add Information</button>
    <?php endif; ?>
</form>

</body>
</html>
