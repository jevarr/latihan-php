<?php
session_start();
require 'auth.php';

Auth::wajibRole(['admin', 'editor', 'viewer']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Beranda</title>
</head>
<body>

    <h2>Halaman Beranda</h2>

    <p>Selamat datang,
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </p>

    <p>Role: <?php echo $_SESSION['role']; ?></p>

    <a href="logout.php">Logout</a>

</body>
</html>