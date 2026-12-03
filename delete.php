
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $matric = $_POST['matric'] ?? '';

    if ($matric == $_SESSION['matric']) {
        die("You cannot delete your own account while logged in.");
    }

    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: users.php");
        exit();
    } else {
        echo "Delete failed.";
    }
} else {
    header("Location: users.php");
    exit();
}
?>
