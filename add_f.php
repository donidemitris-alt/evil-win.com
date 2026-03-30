<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Placeholder logic for adding a friend
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Friend</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="option-content">
    <h3>Add a Friend</h3>
    <form action="add_f.php" method="post">
        <input type="text" name="friend_name" placeholder="Friend's Name" required>
        <input type="email" name="friend_email" placeholder="Friend's Email" required>
        <button type="submit" name="add_friend">Add Friend</button>
    </form>
</div>
</body>
</html>