<?php
session_start();
require_once 'config.php';

// -------------------------
// 1. Admin-only access
// -------------------------
if(!isset($_SESSION['email']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit();
}

// -------------------------
// 2. Handle file upload
// -------------------------
if(isset($_POST['upload'])){

    if(isset($_FILES['uploaded_file']) && $_FILES['uploaded_file']['error'] === UPLOAD_ERR_OK){

        $fileTmpPath = $_FILES['uploaded_file']['tmp_name'];
        $fileName = $_FILES['uploaded_file']['name'];
        $fileSize = $_FILES['uploaded_file']['size'];
        $fileType = $_FILES['uploaded_file']['type'];

        // Sanitize filename
        $fileName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "_", $fileName);

        // Optional: restrict file types
        $allowedExtensions = ['jpg','jpeg','png','pdf','txt'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if(!in_array($ext, $allowedExtensions)){
            die("<p>File type not allowed!</p><a href='upload.php'>Back</a>");
        }

        // Optional: avoid overwriting files
        $fileName = time() . "_" . $fileName;

        // Upload directory
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0755, true);
        }

        $destPath = $uploadDir . $fileName;

        // Move the file
        if(move_uploaded_file($fileTmpPath, $destPath)){
            echo "<p>File uploaded successfully: $fileName</p>";
        } else {
            echo "<p>There was an error moving the file.</p>";
        }

    } else {
        echo "<p>No file uploaded or there was an upload error.</p>";
    }
}
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin File Upload</title>
    <!-- Link the stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="upload-form">
    <h2>Upload a File (Admin Only)</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="uploaded_file" required>
        <input type="text" name="description" placeholder="Optional description">
        <button type="submit" name="upload">Upload</button>
    </form>
    <a href="admin_page.php" class="back-link">← Back to Admin Panel</a>
</div>
</body>
</html>