<?php
// start the session to use it variables for errors and active forms 
session_start();

// retrieve error message from session if there is any 
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

//determine which form should be active 
 $activeForm = $_SESSION['active_form'] ?? 'login';

 //clear all session variables after retrieving them to avoid leftover msgs
 session_unset();

 // function to Display error messages 
 function showError($error){
//Security note: Make sure errors are HTML-escaped to prevent XSS
//return !empty($error) ? "<p class='error-message'>" . htmlspecialchars($error) . "</p>" : '';
    return !empty($error) ? "<p class = 'error-message'>$error</p>" : '';
 }

//function to determine the 'active' CSS class for the correct form 
 function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';
 }


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Full-stack Login & register form with user & admin page</title>
</head>
<body>
    <div class="container">
        <!-- ===== 
         LOGIN FORM 
         =======-->
        <div class="form-box <?php echo isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <!-- Show login errors -->
                <?= showError($errors['login']); ?>

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>

                <!-- Link to switch to register form --> 
                <p>You don't have an account?
                     <a href="#" onclick="showForm('register-form')">Register</a>
                </p>
            </form>
        </div>

        <!-- Register FORM --> 

        <div class="form-box <?php echo isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <!-- Show if there is errors in register form --> 

                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required> 
                <input type="password" name="password" placeholder="Password" required> 

                <!-- user role selection --> 
                <select name="role" required>
                    <option value=""> --Select</option>
                     <option value="user">User</option>
                      <option value="admin">Administartor</option>
                </select>

                <button type="submit" name="register">Register</button>

                <!-- Link to switch to login form -->
                <p> Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>
    <script src="main.js"></script> <!-- JS file for toggling --> 
</body>
</html>