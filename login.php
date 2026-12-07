<?php
session_start();
// Check if user is already logged in, redirect to dashboard
if(isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from $_POST
    // 2. Connect to DB (mysqli_connect)
    // 3. Prepare a query to select user by username
    // 4. Execute query and get result
    // 5. If user exists, get the stored password_hash
    // 6. Use password_verify() to check if submitted password matches the hash
    // 7. If it matches:
    // - Set $_SESSION['username'] = $username;
    // - Redirect to dashboard.php
    // 8. Else, set $error = "Invalid username or password.";
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    require_once 'mysqli-connect.php';
    
    $stmt = mysqli_prepare(
        $conn,
        "SELECT username, password_hash
         FROM users
         WHERE username = ?"
);
    
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['username'] = $row['username'];
            
            header("Location: dashboard.php");
            exit();
        }
    }
    // PHP logic for handling form submission and showing error will go here
    $error = "Invalid username or password";
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Login</title>
</head>
<body>
	<h2>Login</h2>
	<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
	<form method="POST" action="">
		Username: <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? '')?>" required><br><br>
		Password: <input type="password" name="password" required><br><br>
		<input type="submit" value="Login">
	</form>
</body>
</html>