<?php
session_start();
$conn = new mysqli("localhost", "root", "", "zp_latur");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = $_POST['otp'];
    $phone = $_SESSION['otp_phone'];

    $sql = "SELECT * FROM otps WHERE phone='$phone' AND otp='$otp' AND expires_at > NOW()";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['loggedin'] = true;
        $_SESSION['employee_phone'] = $phone;
        echo "<script>alert('Login successful!'); window.location='noticeboard.php';</script>";
    } else {
        echo "<script>alert('Invalid or expired OTP'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="mr">
<head>
<meta charset="UTF-8">
<title>Verify OTP</title>
<style>
body { font-family: Arial; background: #eef2f3; display: flex; height: 100vh; align-items: center; justify-content: center; }
.otp-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.2); width: 300px; }
input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #218838; }
</style>
</head>
<body>
<div class="otp-box">
    <h2>Enter OTP</h2>
    <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Verify</button>
    </form>
</div>
</body>
</html>
