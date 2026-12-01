<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['matric'])) {

    $matric = $_POST['matric'];

    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();

    if ($matric == $_SESSION['matric']) {
        session_destroy();
        header("Location: login.php");
    } else {
        header("Location: display.php");
    }
    exit();
}

if (!isset($_GET['matric'])) {
    header("Location: display.php");
    exit();
}

$matric = $_GET['matric'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Delete User</title>
</head>

<body>

<h2>Delete User</h2>

<p>
    Are you sure you want to delete user
    <?php echo htmlspecialchars($matric); ?>?
</p>

<form method="POST">

    <input type="hidden" name="matric"
           value="<?php echo htmlspecialchars($matric); ?>">

    <input type="submit" value="Yes, Delete">

    <a href="display.php">Cancel</a>

</form>

</body>
</html>