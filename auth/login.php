<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: ../index.php");
            exit;
        }
    }

    echo "<script>alert('Email ឬ Password មិនត្រឹមត្រូវ');</script>";
}

?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Login | Angkor Rice</title>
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

        /* ALERT STYLE */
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
<?php if(isset($_SESSION['success'])): ?>
<div class="alert success">
    <?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert error">
    <?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); endif; ?>

<!-- BACK BUTTON -->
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
        <button class="active">Login</button>
        <a href="register.php"><button type="button">Register</button></a>
    </div>

    <form method="POST">
        <label>Email ឬលេខទូរស័ព្ទ</label>
        <input type="text" name="email" placeholder="បញ្ចូល Email របស់អ្នក" required>

        <label>លេខសម្ងាត់</label>
        <input type="password" name="password" placeholder="បញ្ចូលលេខសម្ងាត់" required>

        <div class="forgot">
            <a href="#">ភ្លេចលេខសម្ងាត់?</a>
        </div>

        <button class="submit-btn" name="login">ចូលប្រើប្រាស់</button>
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
