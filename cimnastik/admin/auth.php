<?php
// Veritabanı ve oturumu başlat
require_once 'db.php';

// Kullanıcı giriş yapmış mı?
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Giriş yapmamışsa, login sayfasına yönlendir
    header('Location: login.php');
    exit;
}

// Oturumun süresi dolmuş mu veya IP adresi değişmiş mi gibi
// ekstra güvenlik kontrollerini buraya ekleyebilirsiniz.
?>