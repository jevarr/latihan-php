<?php
include 'koneksi.php';

$users = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer']
];

foreach ($users as $user) {

    $username = $user[0];
    $password = password_hash($user[1], PASSWORD_DEFAULT);
    $role = $user[2];

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $query,
        "sss",
        $username,
        $password,
        $role
    );

    mysqli_stmt_execute($query);
}

echo "Akun berhasil dibuat!";
?>