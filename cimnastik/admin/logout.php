<?php
require_once 'db.php'; // Oturumu başlatmak için gerekli

// Tüm oturum değişkenlerini sil
$_SESSION = [];

// Oturumu sonlandır
session_destroy();

// Oturum çerezini sil (tarayıcıdan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Login sayfasına yönlendir
header('Location: login.php');
exit;
?>