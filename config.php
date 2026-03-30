<?php
// Database connection configuration
$host = "localhost";       // The hostname of your MySQL server. On XAMPP, usually 'localhost'.
$user = "root";            // MySQL username. 'root' is the default admin user on XAMPP.
$password = "";            // MySQL password. By default, XAMPP's root has an empty password (not secure for production!).
$database = "users_db";    // Name of the database you want to connect to.

// Create a new MySQLi connection object
$conn = new mysqli($host, $user, $password, $database);

// Check if the connection was successful
if( $conn->connect_error){
    // If the connection failed, stop the script and display an error message
    die("Connection Failed: ". $conn->connect_error);
}

// If you reach here, the connection is successful
?>