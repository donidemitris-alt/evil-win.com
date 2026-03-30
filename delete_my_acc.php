<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$userEmail = $_SESSION['email'];

if (isset($_POST['delete_account'])) {
    // Delete user from database
    $stmt = $conn->prepare("DELETE FROM users WHERE email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();

    // Destroy session and logout
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<div class="option-content">
    <h3>Delete Your Account</h3>
    <p>Are you sure you want to delete your account? This action cannot be undone.</p>
    <form action="delete_my_acc.php" method="post">
        <button type="submit" name="delete_account">Yes, Delete My Account</button>
    </form>
</div>
</body>
</html>
