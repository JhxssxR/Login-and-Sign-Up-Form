<?php

session_start();
if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Welcome @<?php echo htmlspecialchars($_SESSION['user_email']); ?></h2>
    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>