<?php
session_start();
require_once '../core/db.php';

// Güvenlik
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
if ($_SESSION['role'] == 'editor') {
    die("<div style='text-align:center; margin-top:50px;'><h3>⛔ Yetkisiz Erişim</h3><p>Düzenleyiciler ayarlar sayfasına erişemez.</p><a href='index.php'>Geri Dön</a></div>");
}
// Ayarları Çek
$settings = $db->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
if (!$settings) {
    $db->query("INSERT INTO settings (id, site_title) VALUES (1, 'QR Menu')");
    header("Refresh:0"); exit;
}

// --- SLIDER SİLME İŞLEMİ ---
if (isset($_GET['delete_slider_id'])) {
    $id = (int)$_GET['delete_slider_id'];
    $q = $db->prepare("SELECT image_path FROM slider_images WHERE id = ?");
    $q->execute([$id]);
    $img = $q->fetchColumn();
    
    if ($img && file_exists("../uploads/" . $img)) {
        unlink("../uploads/" . $img);
    }
    
    $db->prepare("DELETE FROM slider_images WHERE id = ?")->execute([$id]);
    header("Location: settings.php?status=slider_deleted");
    exit;
}

// --- KAYDETME İŞLEMİ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    
    // Resim Yükleme Fonksiyonu
    function uploadImage($input, $prefix, $old) {
        if (isset($_FILES[$input]) && $_FILES[$input]['error'] == 0) {
            $dir = '../uploads/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
            $name = $prefix . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES[$input]['tmp_name'], $dir . $name)) {
                if ($old && file_exists($dir . $old)) unlink($dir . $old);
                return $name;
            }
        }
        return $old;
    }

    // --- SLIDER RESİM YÜKLEME (YENİ EKLENDİ) ---
    if (isset($_FILES['slider_image']) && $_FILES['slider_image']['error'] == 0) {
        // Mevcut resim sayısını kontrol et
        $count = $db->query("SELECT count(*) FROM slider_images")->fetchColumn();
        
        if ($count < 5) {
            $uploadDir = '../uploads/';
            $ext = pathinfo($_FILES['slider_image']['name'], PATHINFO_EXTENSION);
            $fileName = 'slider_' . time() . '_' . rand(100,999) . '.' . $ext;
            
            if (move_uploaded_file($_FILES['slider_image']['tmp_name'], $uploadDir . $fileName)) {
                $db->prepare("INSERT INTO slider_images (image_path) VALUES (?)")->execute([$fileName]);
            }
        }
    }

    
    // Değişkenleri Hazırla
    $params = [
        trim($_POST['site_title']), trim($_POST['slogan']), trim($_POST['footer_text']), trim($_POST['theme_color']), isset($_POST['maintenance_mode'])?1:0,
        trim($_POST['phone']), trim($_POST['whatsapp']), trim($_POST['instagram']), trim($_POST['address']), trim($_POST['currency']),
        trim($_POST['contact_email']), trim($_POST['work_hours']), // YENİ EKLENDİ
        isset($_POST['qr_menu_active'])?1:0, isset($_POST['show_price'])?1:0, isset($_POST['hide_out_of_stock'])?1:0,
        trim($_POST['seo_title']), trim($_POST['seo_desc']), trim($_POST['seo_keywords']),
        trim($_POST['smtp_host']), trim($_POST['smtp_email']), trim($_POST['smtp_password']), (int)$_POST['smtp_port'],
        trim($_POST['home_about_title']), trim($_POST['home_about_text']),
        trim($_POST['home_quality_title']), trim($_POST['home_quality_text']),
        trim($_POST['home_branches_title']), trim($_POST['home_branches_text']),
        uploadImage('logo','logo',$settings['logo']), uploadImage('logo_qr','qrlogo',$settings['logo_qr']),
        uploadImage('favicon','fav',$settings['favicon']), uploadImage('cover_image','cover',$settings['cover_image'])
    ];

    $sql = "UPDATE settings SET 
            site_title=?, slogan=?, footer_text=?, theme_color=?, maintenance_mode=?,
            phone=?, whatsapp=?, instagram=?, address=?, currency=?,
            contact_email=?, work_hours=?, 
            qr_menu_active=?, show_price=?, hide_out_of_stock=?,
            seo_title=?, seo_desc=?, seo_keywords=?,
            smtp_host=?, smtp_email=?, smtp_password=?, smtp_port=?,
            home_about_title=?, home_about_text=?,
            home_quality_title=?, home_quality_text=?,
            home_branches_title=?, home_branches_text=?,
            logo=?, logo_qr=?, favicon=?, cover_image=?
            WHERE id = 1";

    $db->prepare($sql)->execute($params);
    header("Location: settings.php?status=success"); exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayarlar - QR Menu</title>
       <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .nav-tabs .nav-link { color: #555; font-weight: 500; border: none; border-bottom: 3px solid transparent; }
        .nav-tabs .nav-link.active { color: #d35400; border-bottom: 3px solid #d35400; background: none; font-weight: bold; }
        .nav-tabs .nav-link:hover { color: #d35400; }
        .card-header-tabs { margin-bottom: -1px; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php require_once 'inc/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light d-flex flex-column min-vh-100">
            <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-gears text-secondary"></i> Sistem Ayarları</h2>
            </div>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fa-solid fa-check-circle me-2"></i> Ayarlar başarıyla güncellendi!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white pt-3 border-bottom-0">
                        <ul class="nav nav-tabs card-header-tabs" id="settingsTab" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button"><i class="fa-solid fa-sliders me-2"></i> Genel</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#home" type="button"><i class="fa-solid fa-house-chimney me-2"></i> Ana Sayfa</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#contact" type="button"><i class="fa-solid fa-address-card me-2"></i> İletişim</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#seo" type="button" disabled><i class="fa-brands fa-google me-2"></i> SEO</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#mail" type="button" disabled><i class="fa-solid fa-envelope me-2"></i> E-Posta</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#slider" type="button"><i class="fa-solid fa-images me-2"></i> Slider</button></li>
                        </ul>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="general"><?php include 'inc/settings_tabs/general.php'; ?></div>
                            <div class="tab-pane fade" id="home"><?php include 'inc/settings_tabs/homepage.php'; ?></div>
                            <div class="tab-pane fade" id="contact"><?php include 'inc/settings_tabs/contact.php'; ?></div>
                            <div class="tab-pane fade" id="seo"><?php include 'inc/settings_tabs/seo.php'; ?></div>
                            <div class="tab-pane fade" id="mail"><?php include 'inc/settings_tabs/mail.php'; ?></div>
                            <div class="tab-pane fade" id="slider"><?php include 'inc/settings_tabs/slider.php'; ?></div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white text-end py-3 sticky-bottom border-top">
                        <button type="submit" name="update_settings" class="btn btn-success px-5 btn-lg">
                            <i class="fa-solid fa-save me-2"></i> Değişiklikleri Kaydet
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <?php require_once 'inc/footer.php'; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>