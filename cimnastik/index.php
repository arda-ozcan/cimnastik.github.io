<?php
/*
================================================================
BÖLÜM 1: SİTE İÇERİK YÖNETİMİ (VERİTABANINDAN ÇEKME)
================================================================
Tüm içerikler 'admin/db.php' dosyası aracılığıyla
SQLite veritabanından çekilir.
*/

// Veritabanı bağlantısını ve get_all_settings fonksiyonunu dahil et
require_once 'admin/db.php';

// Tüm ayarları $settings adında bir diziye çek
$settings = get_all_settings($db);

/*
================================================================
BÖLÜM 1.5: VERİLERİ ESKİ DEĞİŞKENLERE ATAMA
================================================================
Sitenin HTML kısmında hiçbir değişiklik yapmamak için,
veritabanından çektiğimiz verileri eski değişken adlarına atıyoruz.
*/

// --- Genel Site Ayarları ---
$siteBasligi = $settings['siteBasligi'];
$kulupAdi = $settings['kulupAdi'];
$telefonNumarasi = $settings['telefonNumarasi'];
$adres = $settings['adres'];

// --- Sosyal Medya Linkleri ---
$sosyalMedya = [
    'facebook' => $settings['social_facebook'],
    'instagram' => $settings['social_instagram'],
    'whatsapp' => $settings['social_whatsapp']
];

// --- Hero (Ana Karşılama Alanı) ---
$heroBaslik = $settings['heroBaslik'];
$heroAltBaslik = $settings['heroAltBaslik'];
$heroBuyukResim = "images/hero-image.jpg"; // (Resim yolları şimdilik statik)

// --- Bölüm 1: Cimnastiğin Faydaları ---
$faydalarBaslik = $settings['faydalarBaslik'];
// Veritabanından gelen metni satır satır bölerek listeye dönüştür
$faydalarListesi = explode("\n", $settings['faydalarListesi']);
$faydalarListesi = array_map('trim', $faydalarListesi); // Boşlukları temizle
$faydalarListesi = array_filter($faydalarListesi); // Boş satırları kaldır

// --- Bölüm 2: Neden Cimnastik? ---
$nedenBaslik = $settings['nedenBaslik'];
$nedenMetin = $settings['nedenMetin'];

// --- Galeri Resimleri (Statik) ---
$galeriResimleri = [
    "images/gallery-1.jpg",
    "images/gallery-2.jpg",
    "images/gallery-3.jpg"
];

// --- Bölüm 3: Okul Öncesi ---
$okulOncesiBaslik = $settings['okulOncesiBaslik'];
$okulOncesiMetin = $settings['okulOncesiMetin'];
$okulOncesiSonucMetni = $settings['okulOncesiSonucMetni'];

// --- Footer ---
$footerMetni = date("Y") . " " . htmlspecialchars($kulupAdi) . ". Tüm hakları saklıdır.";


/*
================================================================
BÖLÜM 2: HTML, CSS VE PHP GÖSTERİMİ
================================================================
Aşağıdaki kod, yukarıdaki PHP değişkenlerini kullanarak
sayfayı dinamik olarak oluşturur.
(Bu bölümde hiçbir değişiklik yapmanıza gerek yok)
*/
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteBasligi); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Teko:wght@500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        /*
        ========================================
        TEMEL STİLLER VE RESETLEME
        ========================================
        */
        :root {
            --primary-color: #0056b3;
            /* Ana tema rengi (Örn: Mavi) */
            --secondary-color: #e9ecef;
            /* Arka plan rengi */
            --dark-text: #333;
            --light-text: #f8f9fa;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            /* Navigasyon linklerine tıklayınca yumuşak kaydırma */
        }

        body {
            font-family: 'Roboto', sans-serif;
            font-weight: 300;
            line-height: 1.7;
            color: var(--dark-text);
            background-color: #fff;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Teko', sans-serif;
            /* Başlıklar için daha sportif bir font */
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        h1 {
            font-size: 4rem;
            color: var(--light-text);
            text-transform: uppercase;
        }

        h2 {
            font-size: 2.8rem;
            text-align: center;
        }

        h3 {
            font-size: 1.8rem;
        }

        p {
            margin-bottom: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 80px 0;
        }

        section:nth-child(odd) {
            background-color: var(--secondary-color);
            /* Bölümleri ayırmak için renk farkı */
        }

        /*
        ========================================
        HEADER & NAVİGASYON
        ========================================
        */
        #main-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            /* Modern cam efekti */
            border-bottom: 1px solid #ddd;
            position: sticky;
            /* Üstte yapışık kalır */
            top: 0;
            width: 100%;
            height: var(--header-height);
            z-index: 1000;
        }

        #main-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
        }

        .logo {
            font-family: 'Teko', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;

            /* Sizin eklediğiniz harika kurallar: */
            display: flex;
            align-items: center;

            /* YENİ - Resim ve yazı arasına 10px boşluk ekler */
            gap: 10px;
        }

        /* Önceki adımda eklediğimiz 'img' kuralı da şu şekilde
        ayrı bir kural olarak durmalı (daha doğru CSS için):
        */
        .logo img {
            height: 50px;
            /* Veya logonuz için ayarladığınız yükseklik */
            width: auto;
            /* En-boy oranını korur */
        }

        /* Yazı stilleri zaten .logo'dan geliyor.
        Ama gerekirse buradan yazıyı ayrıca şekillendirebilirsiniz.
        */
        .logo span {
            /* font-size: 2.0rem; /* Gerekirse yazıyı küçültebilirsiniz */
        }

        #main-nav ul {
            display: flex;
            list-style: none;
        }

        #main-nav ul li {
            margin-left: 25px;
        }

        #main-nav ul li a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            padding-bottom: 5px;
            border-bottom: 2px solid transparent;
            transition: color 0.3s, border-bottom 0.3s;
        }

        #main-nav ul li a:hover,
        #main-nav ul li a.active {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
        }

        /* Mobil Navigasyon için (Basit bir toggle butonu eklenebilir) */
        /* Şimdilik yatayda sığacak şekilde tasarlandı */

        /*
        ========================================
        HERO BÖLÜMÜ (ANA FOTOĞRAF)
        ========================================
        */
        #hero {
            height: calc(100vh - var(--header-height));
            /* Ekranı kaplar (header hariç) */
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('<?php echo htmlspecialchars($heroBuyukResim); ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            /* Parallax efekti */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        #hero h1 {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
        }

        #hero p {
            font-size: 1.5rem;
            font-weight: 300;
            color: var(--light-text);
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
            max-width: 600px;
        }

        /*
        ========================================
        FAYDALAR BÖLÜMÜ
        ========================================
        */
        #benefits ul {
            list-style: none;
            padding-left: 20px;
        }

        #benefits ul li {
            position: relative;
            padding-left: 35px;
            /* İkon için yer aç */
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        #benefits ul li::before {
            content: '\f00c';
            /* Font Awesome Check ikonu */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--primary-color);
            /* İkon rengi */
            font-size: 1.2rem;
        }

        /*
        ========================================
        NEDEN BÖLÜMÜ (GALERİ İLE BİRLİKTE)
        ========================================
        */
        #why .content-wrapper {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        #why .text-content {
            flex: 2;
            /* Metin alanı daha geniş */
        }

        #why .gallery-content {
            flex: 1;
            /* Galeri alanı daha dar */
            display: grid;
            grid-template-columns: 1fr;
            /* Tek sütun */
            gap: 15px;
        }

        #why .gallery-content img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        #why .gallery-content img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        /*
        ========================================
        OKUL ÖNCESİ BÖLÜMÜ
        ========================================
        */
        #preschool .container {
            max-width: 900px;
            /* Metin odaklı bölümler daha dar olabilir */
            text-align: center;
        }

        #preschool .final-words {
            font-style: italic;
            font-size: 1.1rem;
            color: #555;
            margin-top: 30px;
            padding: 20px;
            background: #fff;
            border-left: 5px solid var(--primary-color);
            text-align: left;
            border-radius: 0 5px 5px 0;
        }

        /*
        ========================================
        FOOTER
        ========================================
        */
        #main-footer {
            background: var(--dark-text);
            color: var(--light-text);
            text-align: center;
            padding: 40px 20px;
        }

        #main-footer .social-icons a {
            color: var(--light-text);
            font-size: 1.8rem;
            margin: 0 15px;
            transition: color 0.3s, transform 0.3s;
        }

        #main-footer .social-icons a:hover {
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        #main-footer p {
            margin-top: 20px;
            margin-bottom: 0;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /*
        ========================================
        FOOTER STİL GÜNCELLEMESİ (Adres için)
        ========================================
        */
        .footer-address {
            display: flex; /* İkon ve metni yan yana getirir */
            justify-content: center; /* Yatayda ortalar */
            align-items: center; /* Dikeyde ortalar */
            gap: 10px; /* İkon ve yazı arasına 10px boşluk */
            margin-top: 25px; /* Sosyal ikonlarla arasına boşluk */
            color: var(--light-text);
            opacity: 0.9;
            font-size: 1rem;
        }

        .footer-address p {
            margin: 0; /* <p> etiketinin varsayılan alt boşluğunu sıfırlar */
        }
        
        .footer-address .fa-map-marker-alt {
            font-size: 1.2rem; /* Adres ikonunu biraz daha belirgin yapar */
        }

        /* Footer'daki telif hakkı yazısını adresle çakışmaması için güncelledik */
        #main-footer p.copyright {
            margin-top: 20px; /* Adresle arasına boşluk koyar */
            margin-bottom: 0;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /*
        ========================================
        HIZLI ARAMA BUTONU (FLOATING)
        ========================================
        */
        .hizli-arama-butonu {
            position: fixed;
            /* Sayfa kaysa bile sabit kalır */
            bottom: 25px;
            /* Alttan boşluk */
            right: 25px;
            /* Sağdan boşluk */
            z-index: 1001;
            /* Diğer her şeyin üstünde görünür */

            width: 60px;
            height: 60px;
            background-color: #25D366;
            /* Telefon/WhatsApp için tanıdık bir yeşil */
            color: #fff;
            /* İkon rengi (Beyaz) */

            display: flex;
            /* İkonu ortalamak için */
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            /* Daire şekli */
            font-size: 24px;
            /* İkon boyutu */
            text-decoration: none;

            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hizli-arama-butonu:hover {
            transform: scale(1.1);
            /* Üzerine gelince hafifçe büyür */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        /*
        ========================================
        MOBİL UYUMLULUK (Responsive)
        ========================================
        */
        @media (max-width: 768px) {
            h1 {
                font-size: 2.8rem;
            }

            h2 {
                font-size: 2rem;
            }

            #hero p {
                font-size: 1.2rem;
            }

            /* Header navigasyonu mobil için düzenlenmeli (Örn: hamburger menü) */
            /* Şimdilik linkleri küçültüyoruz */
            #main-nav {
                display: none;
            }

            /* Gerçek bir projede burası hamburger menüye dönüşür */
            .logo {
                font-size: 1.8rem;
            }

            #why .content-wrapper {
                flex-direction: column;
                /* Mobil dikey sırala */
            }

            #why .gallery-content {
                grid-template-columns: 1fr 1fr;
                /* Mobilde 2 sütun */
            }
        }

        @media (max-width: 480px) {
            #why .gallery-content {
                grid-template-columns: 1fr;
                /* Çok küçük ekranlarda tekrar 1 sütun */
            }

            #main-footer .social-icons a {
                margin: 0 10px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <header id="main-header">
        <div class="container">
            <a href="#hero" class="logo">
                <img src="images/logo.png" alt="<?php echo htmlspecialchars($kulupAdi); ?>">
                <span><?php echo htmlspecialchars($kulupAdi); ?></span>
            </a>

            <nav id="main-nav">
                <ul>
                    <li><a href="#hero" class="active">Ana Sayfa</a></li>
                    <li><a href="#benefits">Faydaları</a></li>
                    <li><a href="#why">Neden Biz?</a></li>
                    <li><a href="#preschool">Okul Öncesi</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <section id="hero">
            <h1 data-aos="fade-down"><?php echo htmlspecialchars($heroBaslik); ?></h1>
            <p data-aos="fade-up" data-aos-delay="300"><?php echo htmlspecialchars($heroAltBaslik); ?></p>
        </section>

        <section id="benefits">
            <div class="container">
                <h2 data-aos="fade-up"><?php echo htmlspecialchars($faydalarBaslik); ?></h2>
                <ul data-aos="fade-up" data-aos-delay="200">
                    <?php foreach ($faydalarListesi as $fayda): ?>
                        <li><?php echo htmlspecialchars($fayda); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section id="why">
            <div class="container">
                <h2 data-aos="fade-up"><?php echo htmlspecialchars($nedenBaslik); ?></h2>
                <div class="content-wrapper">
                    <div class="text-content" data-aos="fade-right" data-aos-delay="200">
                        <p><?php echo nl2br(htmlspecialchars($nedenMetin)); // nl2br: Paragraf boşluklarını <br> yapar ?>
                        </p>
                    </div>
                    <div class="gallery-content" data-aos="fade-left" data-aos-delay="400">
                        <?php foreach ($galeriResimleri as $resim): ?>
                            <img src="<?php echo htmlspecialchars($resim); ?>" alt="Cimnastik Galerisi">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="preschool">
            <div class="container">
                <h2 data-aos="fade-up"><?php echo htmlspecialchars($okulOncesiBaslik); ?></h2>
                <p data-aos="fade-up" data-aos-delay="200"><?php echo htmlspecialchars($okulOncesiMetin); ?></p>
                <div class="final-words" data-aos="fade-up" data-aos-delay="400">
                    <p><?php echo htmlspecialchars($okulOncesiSonucMetni); ?></p>
                </div>
            </div>
        </section>

    </main>

    <a href="tel:<?php echo htmlspecialchars($telefonNumarasi); ?>" class="hizli-arama-butonu" aria-label="Bizi Arayın"
        data-aos="zoom-in" data-aos-delay="1000">
        <i class="fas fa-phone"></i>
    </a>

    <footer id="main-footer">
    <div class="container">
        <div class="social-icons">
            <?php if (!empty($sosyalMedya['facebook'])): ?>
                <a href="<?php echo htmlspecialchars($sosyalMedya['facebook']); ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <?php endif; ?>
            
            <?php if (!empty($sosyalMedya['instagram'])): ?>
                <a href="<?php echo htmlspecialchars($sosyalMedya['instagram']); ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <?php endif; ?>
            
            <?php if (!empty($sosyalMedya['whatsapp'])): ?>
                <a href="<?php echo htmlspecialchars($sosyalMedya['whatsapp']); ?>" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <?php endif; ?>
        </div>

        <div class="footer-address">
            <i class="fas fa-map-marker-alt"></i> <p><?php echo htmlspecialchars($adres); ?></p>
        </div>
        <p class="copyright"><?php echo htmlspecialchars($footerMetni); ?></p>
    </div>
</footer>

    <script>
        // Sayfa kaydırıldıkça navigasyondaki aktif linki güncelleyen basit bir script
        const sections = document.querySelectorAll('section');
        const navLi = document.querySelectorAll('#main-nav ul li a');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
                    current = section.getAttribute('id');
                }
            });

            navLi.forEach(a => {
                a.classList.remove('active');
                if (a.getAttribute('href') == '#' + current) {
                    a.classList.add('active');
                }
            });
        });
    </script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 800, // Animasyon süresi (milisaniye)
            once: true,     // Animasyonlar sadece bir kez çalışsın (daha temiz bir görünüm için)
            offset: 100     // Eleman görünmeden 100px önce animasyon başlasın
        });
    </script>

</body>

</html>