<?php 
session_start();
require_once 'config.php';


if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];


    // this cause SQL INJECTION if the hacker input ( ' OR '1'='1) the query becomes 
    // SELECT * FROM users WHERE email = '' OR '1'='1' this returns all users in DB  
// Prepared statement to check email    
$stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");    
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    // Email already exists
    $_SESSION['register_error'] = 'Email is already registered!!';
    $_SESSION['active_form'] = 'register';
} else {
    // Insert new user safely
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);
    $stmt->execute();
}
    header("Location: index.php");
    exit();
}

if(isset($_POST['login'])) {
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {

    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];   // ← THIS IS THE FIX

    if($user['role'] === 'admin') {
        header('Location: admin_page.php');
    } else {
        header('Location: user_page.php');
    }
    exit();
}
    }
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();

}



?>