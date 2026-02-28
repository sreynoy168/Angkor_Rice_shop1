
<?php
session_start();
include "config.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s",$u);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 1){
        $row = $res->fetch_assoc();
        if(password_verify($p, $row['password'])){
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Wrong password');</script>";
        }
    } else {
        echo "<script>alert('Admin not found');</script>";
    }
}
?>

<form method="POST">
<h2>Admin Login</h2>
<input name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="login">Login</button>
</form>
