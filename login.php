
<?php
session_start();
include 'db.php';

if (isset($_SESSION['matric'])) {
    header("Location: users.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: users.php");
        exit();

    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login</h2>

<form method="POST">
    Matric:
    <input type="text" name="matric" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">
</form>

<p style="color:red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<br>

<a href="register.php">Register</a> here if you have not.

</body>
</html>
