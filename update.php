
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$matric = $_GET['matric'] ?? '';

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $role = $_POST['role'];

    if (!in_array($role, ['student', 'lecturer'])) {
        die("Invalid role.");
    }

    $sql = "UPDATE users SET name = ?, role = ?
            WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sss",
        $name, $role, $matric
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: users.php");
        exit();
    } else {
        echo "Update failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    Matric:
    <input type="text"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           readonly>
    <br><br>

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br><br>

    Access Level:
    <select name="role">
        <option value="student"
            <?php if ($user['role'] == 'student') echo 'selected'; ?>>
            student
        </option>

        <option value="lecturer"
            <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
            lecturer
        </option>
    </select>

    <br><br>

    <input type="submit" name="update" value="Update">

    <a href="users.php">Cancel</a>

</form>

</body>
</html>
