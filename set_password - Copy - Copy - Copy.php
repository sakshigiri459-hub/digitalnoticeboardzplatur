<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "zp_latur";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['emp']) && isset($_GET['pass'])) {
    $emp = $_GET['emp'];
    $plain = $_GET['pass'];
    $hash = password_hash($plain, PASSWORD_DEFAULT);

    $sql = "UPDATE employees SET emp_password='$hash' WHERE emp_number='$emp'";
    if ($conn->query($sql) === TRUE) {
        echo "Password updated successfully for $emp";
    } else {
        echo "Error updating password: " . $conn->error;
    }
} else {
    echo "Please provide emp and pass in URL";
}

$conn->close();
?>
