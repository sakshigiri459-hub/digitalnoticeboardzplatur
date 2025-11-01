<?php
$host = "localhost";
$db = "zp_latur";
$user = "root";
$pass = "";

// DB connection
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$description = $_POST['description'];
$department = $_POST['department'];

$sql = "INSERT INTO notices (title, description, department) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $title, $description, $department);

if ($stmt->execute()) {
  echo "Notice added successfully";
} else {
  echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
