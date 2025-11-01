<?php
$servername = "localhost";
$username = "root";       // XAMPP default
$password = "";           // XAMPP default
$dbname = "zp_noticeboard";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Database connected successfully";
?>

