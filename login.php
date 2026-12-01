<?php
session_start();
include "db_connect.php";

$error = "";

if (isset($_POST['login'])) {

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: display.php");
            exit();

        } else {
            $error = "Invalid username or password. Please try to login again.";
        }

    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
</head>

<body>
<form method="POST" action="">

    <fieldset style="width: 300px;">

        <label>Matric:</label>
        <input type="text" name="matric" required>
        <br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br>

        <input type="submit" name="login" value="Login">

        <br><br>

        <p>
            <a href="register.php">Register</a>
            here if you have not.
        </p>
		

    </fieldset>

</form>

<?php
if ($error != "") {
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>
</html>