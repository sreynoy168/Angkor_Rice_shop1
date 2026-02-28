if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])) {
            $_SESSION['customer'] = $user['name'];
            $_SESSION['success'] = "ចូលប្រើប្រាស់ជោគជ័យ! សូមស្វាគមន៍ ".$user['name'];
            header("Location: ../index.php");
            exit();
        }
    }

    $_SESSION['error'] = "Email ឬលេខសម្ងាត់មិនត្រឹមត្រូវ!";
    header("Location: login.php");
    exit();
}
