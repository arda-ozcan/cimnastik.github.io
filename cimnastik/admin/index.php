<?php
// 1. GÜVENLİK: Kullanıcı giriş yapmış mı kontrol et
require_once 'auth.php'; // auth.php zaten db.php'yi içerir

$settings = get_all_settings($db); // Tüm ayarları veritabanından çek
$message_settings = '';
$message_password = '';

// 2. İŞLEM: Formlar gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ----------------------------------
    // A. Ayarlar Formu Gönderildiyse
    // ----------------------------------
    if (isset($_POST['save_settings'])) {
        try {
            // Veritabanı işlemini başlat
            $db->beginTransaction();
            
            $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            
            // 'save_settings' butonu dışındaki tüm POST verilerini döngüye al
            foreach ($_POST as $key => $value) {
                if ($key === 'save_settings') continue;
                
                // Ayarı veritabanında güncelle
                $stmt->execute([$value, $key]);
            }
            
            // Değişiklikleri onayla
            $db->commit();
            
            $message_settings = '<div class="alert alert-success">Ayarlar başarıyla güncellendi!</div>';
            
            // Ayarların en güncel halini tekrar çek
            $settings = get_all_settings($db);
            
        } catch (Exception $e) {
            // Hata olursa geri al
            $db->rollBack();
            $message_settings = '<div class="alert alert-danger">Bir hata oluştu: ' . $e->getMessage() . '</div>';
        }
    }
    
    // ----------------------------------
    // B. Şifre Değiştirme Formu Gönderildiyse
    // ----------------------------------
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Kullanıcının mevcut şifresini veritabanından al
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        // 1. Eski şifre doğru mu?
        if ($user && password_verify($old_password, $user['password'])) {
            
            // 2. Yeni şifreler eşleşiyor mu?
            if ($new_password === $confirm_password) {
                
                // 3. Yeni şifre yeterince güçlü mü? (İsteğe bağlı, örn: en az 6 karakter)
                if (strlen($new_password) >= 6) {
                    
                    // Yeni şifreyi HASH'le
                    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Veritabanında güncelle
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$new_password_hash, $_SESSION['user_id']]);
                    
                    $message_password = '<div class="alert alert-success">Şifre başarıyla değiştirildi!</div>';
                    
                } else {
                    $message_password = '<div class="alert alert-danger">Yeni şifre en az 6 karakter olmalıdır.</div>';
                }
            } else {
                $message_password = '<div class="alert alert-danger">Yeni şifreler eşleşmiyor!</div>';
            }
        } else {
            $message_password = '<div class="alert alert-danger">Eski şifreniz hatalı!</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Teko:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-header">
            Yönetim Paneli
        </div>
        <ul class="sidebar-nav">
            <li><a href="index.php" class="active"><i class="fas fa-cog"></i> Site Ayarları</a></li>
            </ul>
        <div class="sidebar-footer">
            <a href="logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Güvenli Çıkış
            </a>
        </div>
    </nav>

    <main class="main-content">
        <header>
            <h1>Site Ayarları</h1>
        </header>

        <div class="card">
            <div class="card-header">
                <h2>Genel Site İçerikleri</h2>
            </div>
            <div class="card-body">
                <?php echo $message_settings; ?>
                <form action="index.php" method="POST">
                    
                    <div class="form-group">
                        <label for="kulupAdi">Site Logo Metni (Kulüp Adı)</label>
                        <input type="text" id="kulupAdi" name="kulupAdi" class="form-control" value="<?php echo htmlspecialchars($settings['kulupAdi']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="siteBasligi">Tarayıcı Sekme Başlığı</label>
                        <input type="text" id="siteBasligi" name="siteBasligi" class="form-control" value="<?php echo htmlspecialchars($settings['siteBasligi']); ?>">
                    </div>

                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="heroBaslik">Ana Başlık (Hero)</label>
                        <input type="text" id="heroBaslik" name="heroBaslik" class="form-control" value="<?php echo htmlspecialchars($settings['heroBaslik']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="heroAltBaslik">Ana Alt Başlık (Hero)</label>
                        <input type="text" id="heroAltBaslik" name="heroAltBaslik" class="form-control" value="<?php echo htmlspecialchars($settings['heroAltBaslik']); ?>">
                    </div>
                    
                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="faydalarBaslik">"Faydaları" Bölümü Başlığı</label>
                        <input type="text" id="faydalarBaslik" name="faydalarBaslik" class="form-control" value="<?php echo htmlspecialchars($settings['faydalarBaslik']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="faydalarListesi">"Faydaları" Listesi (Her maddeyi yeni bir satıra yazın)</label>
                        <textarea id="faydalarListesi" name="faydalarListesi" class="form-control" rows="8"><?php echo htmlspecialchars($settings['faydalarListesi']); ?></textarea>
                    </div>

                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="nedenBaslik">"Neden Cimnastik" Başlığı</label>
                        <input type="text" id="nedenBaslik" name="nedenBaslik" class="form-control" value="<?php echo htmlspecialchars($settings['nedenBaslik']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="nedenMetin">"Neden Cimnastik" Metni</label>
                        <textarea id="nedenMetin" name="nedenMetin" class="form-control" rows="6"><?php echo htmlspecialchars($settings['nedenMetin']); ?></textarea>
                    </div>

                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="okulOncesiBaslik">"Okul Öncesi" Başlığı</label>
                        <input type="text" id="okulOncesiBaslik" name="okulOncesiBaslik" class="form-control" value="<?php echo htmlspecialchars($settings['okulOncesiBaslik']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="okulOncesiMetin">"Okul Öncesi" Paragraf 1</label>
                        <textarea id="okulOncesiMetin" name="okulOncesiMetin" class="form-control" rows="4"><?php echo htmlspecialchars($settings['okulOncesiMetin']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="okulOncesiSonucMetni">"Okul Öncesi" Paragraf 2 (Sonuç)</label>
                        <textarea id="okulOncesiSonucMetni" name="okulOncesiSonucMetni" class="form-control" rows="4"><?php echo htmlspecialchars($settings['okulOncesiSonucMetni']); ?></textarea>
                    </div>
                    
                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="adres">Adres (Footer)</label>
                        <input type="text" id="adres" name="adres" class="form-control" value="<?php echo htmlspecialchars($settings['adres']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="telefonNumarasi">Telefon Numarası (Tıkla-Ara butonu için, +90 formatında)</label>
                        <input type="text" id="telefonNumarasi" name="telefonNumarasi" class="form-control" value="<?php echo htmlspecialchars($settings['telefonNumarasi']); ?>">
                    </div>

                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="social_facebook">Facebook Linki</label>
                        <input type="text" id="social_facebook" name="social_facebook" class="form-control" value="<?php echo htmlspecialchars($settings['social_facebook']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="social_instagram">Instagram Linki</label>
                        <input type="text" id="social_instagram" name="social_instagram" class="form-control" value="<?php echo htmlspecialchars($settings['social_instagram']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="social_whatsapp">WhatsApp Linki (wa.me/)</label>
                        <input type="text" id="social_whatsapp" name="social_whatsapp" class="form-control" value="<?php echo htmlspecialchars($settings['social_whatsapp']); ?>">
                    </div>

                    <button type="submit" name="save_settings" class="btn btn-primary btn-success">
                        <i class="fas fa-save"></i> Tüm Ayarları Kaydet
                    </button>
                    
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Güvenlik Ayarları</h2>
            </div>
            <div class="card-body">
                <?php echo $message_password; ?>
                <form action="index.php" method="POST">
                    <div class="form-group">
                        <label for="old_password">Eski Şifre</label>
                        <input type="password" id="old_password" name="old_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Yeni Şifre</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Yeni Şifre (Tekrar)</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fas fa-key"></i> Şifreyi Değiştir
                    </button>
                </form>
            </div>
        </div>

    </main>

</body>
</html>