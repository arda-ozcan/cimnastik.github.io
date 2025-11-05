<?php
// Bu dosyayı en üste ekleyerek oturum ve veritabanı bağlantısını başlatıyoruz
require_once 'db.php';

$error = '';

// Eğer kullanıcı zaten giriş yapmışsa, panele yönlendir
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Form gönderildiyse...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kullanıcıyı veritabanında ara
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Kullanıcı bulunduysa VE şifre doğruysa (hash ile kontrol)
    if ($user && password_verify($password, $user['password'])) {
        
        // GÜVENLİK: Oturum ID'sini yeniden oluştur (Session Fixation önlemi)
        session_regenerate_id(true);
        
        // Oturum değişkenlerini ayarla
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['loggedin'] = true; // Güvenlik kontrolü için

        // Ana panele yönlendir
        header('Location: index.php');
        exit;
        
    } else {
        // Hatalı giriş
        $error = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli Girişi</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Teko:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-container">

    <div class="login-box">
        <h1>Yönetim Paneli</h1>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label for="username">Kullanıcı Adı</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Giriş Yap</button>
        </form>
    </div>

</body>
</html>