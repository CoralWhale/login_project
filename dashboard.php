<?php
session_start();
// Check if user is not logged in, redirect to login page
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
	<title>Dashboard</title>
</head>
<body>
	<div class="container">
        <h2>Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars_decode($_SESSION['username']); ?>!</p>
        <p><a href="logout.php">Logout</a></p>
    </div>
</body>
</html>