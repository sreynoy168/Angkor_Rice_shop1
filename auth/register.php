<?php
session_start();
include '../config/db.php';

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password !== $confirm) {
        $_SESSION['error'] = "លេខសម្ងាត់មិនដូចគ្នា!";
        header("Location: register.php");
        exit();
    }

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Email នេះមានរួចហើយ!";
        header("Location: register.php");
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users(name,email,password)
        VALUES('$name','$email','$hash')");

    $_SESSION['success'] = "ចុះឈ្មោះជោគជ័យ! សូម Login";
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Register | Angkor Rice</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .back-container {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .back-link {
            text-decoration: none;
            font-size: 15px;
            color: #1f3b2d;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .back-link:hover {
            color: #c49a6c;
        }

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 25px;
            border-radius: 8px;
            font-weight: 500;
            z-index: 9999;
            animation: slideIn 0.4s ease;
        }

        .success { background: #1f3b2d; color: white; }
        .error { background: #c0392b; color: white; }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

<!-- ALERT -->
<?php if(isset($_SESSION['error'])): ?>
<div class="alert error">
    <?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="back-container">
    <a href="javascript:history.back()" class="back-link">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

<div class="auth-container">

    <div class="auth-header">
        <div class="logo">🌾 ANGKOR RICE</div>
    </div>

    <div class="auth-tabs">
        <a href="login.php"><button type="button">Login</button></a>
        <button class="active">Register</button>
    </div>

    <form method="POST">
        <label>ឈ្មោះ</label>
        <input type="text" name="name" placeholder="បញ្ចូលឈ្មោះ" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="បញ្ចូល Email" required>

        <label>លេខសម្ងាត់</label>
        <input type="password" name="password" placeholder="បង្កើតលេខសម្ងាត់" required>

        <label>បញ្ជាក់លេខសម្ងាត់</label>
        <input type="password" name="confirm" placeholder="បញ្ចូលម្តងទៀត" required>

        <button class="submit-btn" name="register">ចុះឈ្មោះ</button>
    </form>

    <div class="divider">ឬចូលដោយ</div>

    <div class="social-login">
        <div>f</div>
        <div>G</div>
        <div></div>
    </div>

</div>

<script>
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if(alert) alert.style.display = 'none';
}, 3000);
</script>

</body>
</html>
