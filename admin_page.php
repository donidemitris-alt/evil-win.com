<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administartor page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <!--=== Welcome box with logout button ==-->
    <div class="box">
        <h1>Welcome, <span><?= $_SESSION['name']; ?> </span></h1>
        <p>this is Admin page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
</div>
        <!-- Admin options in Dashboard--> 
    <div class="admin-panel" role="region" aria-label="Admin Panel">
    <h2>Welcome to Your Admin Panel</h2>
    <div class="options">
        <a href="check_users.php" class="option-btn" role="button" tabindex="0">👥 Check Users Accounts & Permissions</a>
        <a href="delete_user.php" class="option-btn" role="button" tabindex="0">🗑️ Delete Specific User Account</a>
        <a href="upload.php" class="option-btn" role="button" tabindex="0">📤 Upload File</a>
    </div>
</div>
</body>
</html>