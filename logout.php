<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - TaskFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="logout-box">
        <div class="logo-container" style="justify-content: center; margin-bottom: 40px;">
            <img src="assets/logo.png" alt="Logo" class="img-logo"> TaskFlow
        </div>

        <img src="assets/logout.png" alt="Sukses Logout" style="width: 250px; height: 250px; object-fit: contain; margin-bottom: 20px;">

        <h1 class="logout-title">Anda Telah Berhasil Keluar</h1>
        <p class="logout-desc">Terima kasih telah menggunakan aplikasi manajemen<br>tugas, sampai jumpa kembali</p>
        
        <a href="login.php" class="btn btn-primary" style="padding: 20px 60px; font-size: 24px;">Masuk Kembali</a>
    </div>
</body>
</html>