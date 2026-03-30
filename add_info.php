<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['add_info'])) {
    $info = $_POST['info'];
    $email = $_SESSION['email'];

    // Save user info in DB (example: you might need a `user_info` table)
    $stmt = $conn->prepare("UPDATE users SET info = ? WHERE email = ?");
    $stmt->bind_param("ss", $info, $email);
    $stmt->execute();

    $message = "Information updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add information about you </title>
    <link rel="stylesheet" href="style.css">
</body>
</html>

<div class="option-content">
    <h3>Add Personal Information</h3>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>
    <form action="add_info.php" method="post">
        <textarea name="info" placeholder="Enter your information" required></textarea>
        <button type="submit" name="add_info">Save</button>
    </form>
</div>
</head>
<body>