<?php
session_start();
require 'auth.php';

Auth::wajibRole(['admin']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
</head>
<body>

    <h2>Halaman Admin</h2>

    <p>Selamat datang,
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </p>

    <p>Role: Admin</p>

    <a href="logout.php">Logout</a>

</body>
</html>