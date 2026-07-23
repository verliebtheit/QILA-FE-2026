<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>p, <?php echo $_SESSION['username']; ?> </h2>
    <a href="logout.php">Logout</a>
</body>

</html>