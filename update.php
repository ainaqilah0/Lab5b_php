<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include "db_connect.php";

if (!isset($_GET['matric']) && !isset($_POST['update'])) {
    header("Location: display.php");
    exit();
}

if (isset($_POST['update'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();

    header("Location: display.php");
    exit();
}

$matric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: display.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Update User</title>
</head>

<body>

<fieldset style="width: 300px;">

<h2>Update User</h2>

<form method="POST">

    <label>Matric</label>
    <input type="text" name="matric"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           readonly>
    <br>

    <label>Name</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br>

    <label>Access Level</label>
    <select name="role" required>
        <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>
            Student
        </option>
        <option value="lecturer" <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
            Lecturer
        </option>
    </select>
    <br>

    <input type="submit" name="update" value="Update">

    <a href="display.php">Cancel</a>

</form>

</fieldset>

</body>
</html>