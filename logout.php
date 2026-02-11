<?php
session_start();

// Menghapus semua variabel session
$_SESSION = array();

// Jika ingin menghapus session cookie, maka session cookie juga harus dihapus
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan session
session_destroy();

// Alihkan ke halaman login
header("location:login_admin.php");
exit;
?>