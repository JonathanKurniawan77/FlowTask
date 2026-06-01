<?php
session_start();

if (isset($_SESSION['user_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['user_logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-bg-shape-1"></div>
        <div class="login-bg-shape-2"></div>
        
        <div class="login-box">
            <h2 class="login-title">TaskFlow</h2>
            <h1 class="login-subtitle">Masuk ke Akun Anda</h1>
            <p class="login-desc">Silahkan masuk untuk melanjutkan ke akun anda</p>

            <?php if ($error != ""): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label>EMAIL</label>
                    <input type="text" name="email" required>
                </div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" name="password" required>
                </div>
                
                <div class="login-options">
                    <label><input type="checkbox"> Ingat Saya</label>
                    <a href="#">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-login">Masuk</button>
            </form>

            <p class="register-link">Belum punya akun? <a href="#">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>