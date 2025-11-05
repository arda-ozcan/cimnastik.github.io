<?php
// GÜVENLİ OTURUM BAŞLATMA
// Sunucuda 'strict mode' etkin değilse manuel olarak etkinleştir.
// Bu, oturumun sadece sunucu tarafından başlatılan ID'leri kullanmasını sağlar.
ini_set('session.use_strict_mode', 1);
// Oturum çerezleri sadece HTTPS üzerinden gönderilsin (canlıya çıkınca 'true' yapın)
// ini_set('session.cookie_secure', 1); 
// Oturum çerezleri sadece HTTP üzerinden erişilebilir olsun, JavaScript erişemesin (XSS koruması)
ini_set('session.cookie_httponly', 1);
// Oturum çerezleri sadece bu domain için geçerli olsun
ini_set('session.cookie_samesite', 'Strict');

// Oturumu başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // 1. VERİTABANI BAĞLANTISI (SQLite)
    // Veritabanı dosyası, ana dizindeki 'database' klasöründe olacak
    $db_path = __DIR__ . '/../database/site_data.db';
    $db = new PDO('sqlite:' . $db_path);
    
    // Hata modunu ayarla (Hata ayıklama için çok önemli)
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Verileri ilişkilendirilebilir dizi (key-value) olarak çek
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 2. KULLANICI TABLOSUNU OLUŞTUR (Yoksa)
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL
        )
    ");

    // 3. AYARLAR TABLOSUNU OLUŞTUR (Yoksa)
    // Esnek olması için (key-value) şeklinde bir tablo yapacağız
    $db->exec("
        CREATE TABLE IF NOT EXISTS settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT
        )
    ");

    // 4. VARSAYILAN YÖNETİCİ VE AYARLARI KONTROL ET (İlk Kurulum)
    
    // Kullanıcı var mı diye bak
    $userCheck = $db->query("SELECT COUNT(*) as count FROM users")->fetchColumn();
    if ($userCheck == 0) {
        // Varsayılan şifreyi HASH'le
        // GÜVENLİK: Şifreyi ASLA düz metin olarak saklama!
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $defaultPassword]);
    }

    // Ayarlar var mı diye bak
    $settingsCheck = $db->query("SELECT COUNT(*) as count FROM settings")->fetchColumn();
    if ($settingsCheck == 0) {
        // BU BÖLÜM, SİTENİZDEKİ VARSAYILAN VERİLERİ VERİTABANINA AKTARIR (Sadece 1 kez çalışır)
        $defaultSettings = [
            'siteBasligi' => 'Cimnastik Kulübü | Ana Sayfa',
            'kulupAdi' => 'Nova Cimnastik',
            'telefonNumarasi' => '+905551234567',
            'adres' => 'Örnek Mah. Spor Cad. No:123 Kat:4, 07000 Muratpaşa/Antalya',
            'social_facebook' => 'https://facebook.com/kullaniciadi',
            'social_instagram' => 'https://instagram.com/kullaniciadi',
            'social_whatsapp' => 'https://wa.me/905550001122',
            'heroBaslik' => 'Potansiyelini Keşfet, Harekete Geç!',
            'heroAltBaslik' => 'Profesyonel eğitmenlerle cimnastiğin temelini bizimle atın.',
            'faydalarBaslik' => 'Cimnastiğin Faydaları',
            'faydalarListesi' => "Spor, çocuğunuzun daha sosyal ve dışa dönük bireyler olarak gelişmesine imkan tanır.\nHiperaktif çocuklarda daha sakin davranış durumu oluşmasını sağlar.\nDuruş bozukluklarının düzeltilebilmesine yardımcı olur.\nDenge sorunu yaşayan çocuklarda olumlu yönde ilerleme sağlar.\nİletişim kuramayan çocukların sosyalleşebilmesine imkan tanır.\nÇocuğunuzun yaşıtları arasında daha aktif ve girişken olabilmesini sağlar.\nYaşıtlarına oranla her alanda daha fazla başarı gösterebilmesine yardımcı olur.\nYaşıtlarına göre daha olgun ve vicdani sorumluluk sahibi olabilmesine imkan tanır.",
            'nedenBaslik' => 'Neden Cimnastik?',
            'nedenMetin' => "Cimnastik sporu vucudumuzdaki tüm kaslara eşit davranır. Amaç fiziksel uyum sağlamak olduğunda Cimnastik ideal bir yöntem olarak karşımıza çıkar. İyi ve doğru yönlendirilmiş Cimnastik programı esneklik, koordinasyon, kuvvet, çabukluk gibi fiziksel özellikleri geliştirir. Ayrıca bale, modern dans, folklor gibi sanatlarının figürlerini çeşitli cimnastik hareketleri ile birleştirmeleri, bu sporu yapanlarda yaratıcılık özelliğinin de geliştirilmesine neden olur. İşte bu özellikleri ile cimnastik, sporun temeli olarak kabul edilen çok teknik bir daldır.",
            'okulOncesiBaslik' => 'Okul Öncesi Çocuklar İçin Cimnastik',
            'okulOncesiMetin' => "Okul öncesi çocuklarda öncelikle hareketliliği sağlayacak aktivitelerin yapılması, yaş dönemlerine göre hazırlanmış özel programlarla doğal gelişimlerinin desteklenmesi gerekmektedir ve bu yüzden cimnastik sporu, otomatik olarak tercih sırasında ön planda olmalıdır.",
            'okulOncesiSonucMetni' => "Cimnastik, öncelikle spor yapma kültürünü çocuklara aktardıktan sonra, onlara en doğru aktivitelerin yapılması için bilinçli tercih imkanı sunmaktadır. Bu yüzden spor dalı seçmeden önce, çocukların doğal gelişim ihtiyaçlarına cevap veren doğru programlar uygulayan bir eğitim merkezini tercih etmelisiniz."
        ];

        // Veritabanına toplu ekleme
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        foreach ($defaultSettings as $key => $value) {
            $stmt->execute([$key, $value]);
        }
    }

} catch (PDOException $e) {
    // Hata olursa göster
    echo "Veritabanı bağlantı hatası: " . $e->getMessage();
    exit;
}

// Tüm ayarları çekip bir diziye atayan yardımcı fonksiyon
function get_all_settings($db) {
    $settings = [];
    $stmt = $db->query("SELECT * FROM settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}
?>