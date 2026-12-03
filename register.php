
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="">
    Matric:
    <input type="text" name="matric" maxlength="10" required>
    <br><br>

    Name:
    <input type="text" name="name" maxlength="100" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Role:
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if (!in_array($role, ['student', 'lecturer'])) {
        die("Invalid role.");
    }

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssss",
        $matric, $name, $password, $role
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Registration successful!";
    } else {
        echo "Registration failed: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>

<br><br>

<p>Already have an account?</p>

<a href="login.php">
    <button type="button">Login</button>
</a>

</body>
</html>
