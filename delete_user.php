<?php
session_start();
require_once 'config.php'; // database connection

// -------------------------
// 1. Only allow admin users
// -------------------------
if(!isset($_SESSION['email']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit();
}

// -------------------------
// 2. Check if ID is provided
// -------------------------
if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // Optional: prevent admin from deleting themselves
    if($id == ($_SESSION['id'] ?? 0)){
        header("Location: check_users.php");
        exit();
    }

    // -------------------------
    // 3. Prepare DELETE query
    // -------------------------
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// -------------------------
// 4. Redirect back to users list
// -------------------------
header("Location: check_users.php");
exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Check Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>All Users</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']); ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['role']); ?></td>
        <td>
            <a class="delete-btn"
   href="delete_user.php?id=<?= $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this user?');">
   Delete
</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<a href="admin_page.php">Back to Admin Panel</a>
</body>
</html>