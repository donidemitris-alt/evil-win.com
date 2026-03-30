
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
    <title>User page</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h1>Hello, <span><?= $_SESSION['name']; ?> </span></h1>
        <p>This is an <span> user</span> page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
</div>
<div class="admin-panel" role="region" aria-label="Admin Panel">
    <h2>Welcome to Your User Panel</h2>
    <div class="options">
        <a href="add_f.php" class="option-btn" role="button" tabindex="0">👥 Add a friend </a>
        <a href="delete_my_acc.php" class="option-btn" role="button" tabindex="0">🗑️ Delete Account</a>
        <a href="add_info.php" class="option-btn" role="button" tabindex="0">📤 Add information about you</a>
    </div>
</div>
    
</body>
</html>