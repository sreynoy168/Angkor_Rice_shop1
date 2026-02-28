<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // login.php
$stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()) {
    if(password_verify($password, $row['password'])) {
        $_SESSION['admin'] = $row['username'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Wrong password');</script>";
    }
}

}
?>



<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="auth-container">
<h2>Admin Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>


</div>
</body>
</html>

