<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>सूचना फलक</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>सूचना फलक</h1>

<form method="POST" action="add-notice.php">
  Department: <input type="text" name="department" required><br>
  Title: <input type="text" name="title" required><br>
  Description: <textarea name="description" required></textarea><br>
  <input type="submit" value="+ Add Notice">
</form>

<hr>

<h2>Notices</h2>
<?php
$sql = "SELECT * FROM notices ORDER BY date DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<h3>" . $row['title'] . " (" . $row['department'] . ")</h3>";
        echo "<p>" . $row['description'] . "</p>";
        echo "<small>Posted on: " . $row['date'] . "</small><hr>";
    }
} else {
    echo "<p>No notices yet.</p>";
}
$conn->close();
?>
</body>
</html>
