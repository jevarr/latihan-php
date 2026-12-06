<?php

class Auth {

    public static function wajibLogin() {
        if (empty($_SESSION['login'])) {
            header("Location: login.php");
            exit();
        }
    }

    public static function wajibRole($boleh) {
        self::wajibLogin();

        if (!in_array($_SESSION['role'], $boleh, true)) {
            http_response_code(403);
            exit("403 - Akses ditolak");
        }
    }
}

?>