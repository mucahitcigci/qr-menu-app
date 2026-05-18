<?php
session_start();
require_once 'core/db.php';

// Ayarları Çek
$settings = $db->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

// Bakım Modu Kontrolü
if (($settings['maintenance_mode'] ?? 0) && !isset($_SESSION['admin_id'])) {
    die("Bakımdayız.");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - <?php echo htmlspecialchars($settings['site_title']); ?></title>
    
    <?php if(!empty($settings['favicon'])): ?>
        <link rel="icon" href="uploads/<?php echo $settings['favicon']; ?>" type="image/x-icon">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

   <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: <?php echo $settings['theme_color'] ?: '#8b7d6b'; ?>;
            --gold-gradient-start: #ebdcb2;
            --gold-gradient-end: #dcc692;
            --brown-icon: #8b7d6b;
            --text-brown: #6d6052;
            --text-dark: #333;
            --bg-light: #fcfbf8;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-dark); 
        }
        
        /* Header Kısmı */
        .page-header {
         
            background-image: linear-gradient(
    to bottom,
    rgba(0, 60, 0, 0.6),
    rgba(0, 80, 0, 0.75)
), url("assets/images/contact-bg.jpg");

            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 50px;
            border-bottom: 5px solid #c5a059; /* Altına ince altın çizgi */
        }
        .page-title { font-family: 'Playfair Display', serif; font-size: 3rem; text-shadow: 0 2px 10px rgba(0,0,0,0.5); }

        /* --- PREMIUM İLETİŞİM KARTLARI (NEDEN BİZ TARZI) --- */
        .contact-card {
            background: linear-gradient(to bottom, var(--gold-gradient-start), var(--gold-gradient-end));
            border-radius: 15px;
            padding: 40px 25px;
            text-align: center;
            height: 100%;
            border: 1px solid #d4c495;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.2);
        }
        
        .contact-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 15px 30px rgba(197, 160, 89, 0.4);
        }
        
        /* İkon Kutusu (Kahve Rengi & Karemsi) */
        .icon-box {
            width: 70px;
            height: 70px;
            background: var(--brown-icon);
            color: white;
            border-radius: 12px; /* Tam yuvarlak değil, hafif köşeli */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        /* Başlık (El Yazısı Fontu) */
        .card-title { 
            font-family: 'Great Vibes', cursive; /* Şık el yazısı */
            font-weight: 400; 
            margin-bottom: 15px; 
            color: var(--text-brown); 
            font-size: 2.2rem; 
            line-height: 1.2;
        }
        
        /* İçerik Metni */
        .card-text { 
            color: #6d6052; 
            font-size: 0.95rem; 
            line-height: 1.6; 
            font-weight: 500;
        }
        
        .card-text a { 
            text-decoration: none; 
            color: #444; 
            transition: 0.3s; 
            font-weight: 600;
        }
        .card-text a:hover { color: #000; text-decoration: underline; }

        /* Destek Alanı */
        .support-section {
            background: white;
            padding: 60px 0;
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        .btn-whatsapp-big {
            background-color: #25D366;
            color: white;
            font-weight: 600;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
            text-decoration: none;
        }
        .btn-whatsapp-big:hover { background-color: #1ebc57; color: white; transform: scale(1.05); }

        /* Harita */
        .map-container { width: 100%; height: 400px; margin-top: 50px; filter: grayscale(20%); border-top: 5px solid #c5a059; }
    </style>
</head>
    <?php require_once 'includes/head.php'; ?>
<body>

      <?php require_once 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1 class="page-title animate__animated animate__fadeInDown">İletişim</h1>
            <p class="lead">Bizimle iletişime geçmekten çekinmeyin.</p>
        </div>
    </section>

    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3" style="color: var(--primary-color);">Bize Ulaşın</h2>
                <p class="text-muted">
                    Hizmetlerimiz hakkında daha fazla bilgi almak, teklif istemek ya da iş birliği için bizimle iletişime geçebilirsiniz. 
                    Size en kısa sürede dönüş yapmaktan memnuniyet duyarız.
                </p>
                <hr class="w-25 mx-auto" style="border-color: var(--primary-color); opacity: 1;">
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
                    <h4 class="card-title" style="color: var(--text-brown);">Adresimiz</h4>
                    <p class="card-text">
                        <?php echo nl2br(htmlspecialchars($settings['address'] ?? 'Adres bilgisi girilmedi.')); ?>
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <div class="icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                    <h4 class="card-title" style="color: var(--text-brown);">İletişim Numarası</h4>
                    <div class="card-text">
                        <p class="mb-2">
                            <strong>Tel:</strong> 
                            <a href="tel:<?php echo str_replace(' ', '', $settings['phone']); ?>">
                                <?php echo htmlspecialchars($settings['phone'] ?? '-'); ?>
                            </a>
                        </p>
                        <p style="color: var(--text-brown);"> 
                            <strong>E-posta:</strong> 
                            <a style="color: var(--text-brown);" href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>">
                                <?php echo htmlspecialchars($settings['contact_email'] ?? '-'); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
                    <h4 class="card-title" style="color: var(--text-brown);">Çalışma Saatlerimiz</h4>
                    <p class="card-text" style="color: var(--text-brown);">
                        <?php echo nl2br(htmlspecialchars($settings['work_hours'] ?? 'Her gün hizmetinizdeyiz.')); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php if(!empty($settings['whatsapp'])): ?>
    <section class="support-section">
        <div class="container">
            <h3 class="fw-bold mb-3">Canlı Desteğe mi İhtiyacınız Var?</h3>
            <p class="text-muted mb-4">Siparişleriniz veya sorularınız için WhatsApp hattımızdan bize anında ulaşabilirsiniz.</p>
            <a href="https://wa.me/<?php echo str_replace(['+',' '], '', $settings['whatsapp']); ?>" target="_blank" class="btn-whatsapp-big">
                <i class="fa-brands fa-whatsapp fa-lg me-2"></i> WhatsApp Destek Hattı
            </a>
        </div>
    </section>
    <?php endif; ?>

    <?php if(!empty($settings['address'])): ?>
    <div class="map-container">
        <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" 
            src="https://maps.google.com/maps?q=<?php echo urlencode($settings['address']); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed">
        </iframe>
    </div>
    <?php endif; ?>

   <?php require_once 'includes/footer.php'; ?>

</body>
</html>