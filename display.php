<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include "db_connect.php";

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Lab 5b - Display Users</title>
</head>

<body>

<h2>Registered Users</h2>

<p>
    Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
    <a href="logout.php">Logout</a>
</p>

<table border="1">

    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php
    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['matric']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";

        echo "<td>
                <a href='update.php?matric=" . urlencode($row['matric']) . "'>Update</a>
                <a href='delete.php?matric=" . urlencode($row['matric']) . "'>Delete</a>
              </td>";

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>