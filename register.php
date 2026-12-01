<!DOCTYPE html>
<html lang="en">

<head>
    <title>Registration</title>
</head>

<body>

<?php
include "db_connect.php";

if (isset($_POST['submit'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Registration failed.";
    }

    $stmt->close();
}
?>

<form method="POST" action="">

    <fieldset style="width: 300px;">

        <label>Matric:</label>
        <input type="text" name="matric" maxlength="10" required>
        <br>

        <label>Name:</label>
        <input type="text" name="name" required>
        <br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br>

        <label>Role:</label>

        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>

        <br>

        <input type="submit" name="submit" value="Submit">

    </fieldset>

</form>

</body>
</html>