<?php
session_start();
require_once '../core/db.php';

// Güvenlik
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// --- FONKSİYON: RESMİ DÖNDÜR, WEBP'YE ÇEVİR VE SIKIŞTIR ---
function uploadAsWebP($source, $destination, $quality = 80) {
    $info = getimagesize($source);
    if ($info === false) return false;

    $mime = $info['mime'];

    // Resmi belleğe al
    switch ($mime) {
        case 'image/jpeg': $image = imagecreatefromjpeg($source); break;
        case 'image/png':  $image = imagecreatefrompng($source); break;
        case 'image/gif':  $image = imagecreatefromgif($source); break;
        case 'image/webp': $image = imagecreatefromwebp($source); break;
        default: return false;
    }

    // --- EXIF DÖNDÜRME DÜZELTMESİ (MOBİL İÇİN) ---
    // Sadece JPEG formatında EXIF verisi olur ve genelde sorun buradadır.
    if ($mime == 'image/jpeg' && function_exists('exif_read_data')) {
        // @ işareti olası okuma hatalarını gizler
        $exif = @exif_read_data($source);
        
        if (!empty($exif['Orientation'])) {
            switch ($exif['Orientation']) {
                case 3:
                    $image = imagerotate($image, 180, 0);
                    break;
                case 6:
                    $image = imagerotate($image, -90, 0); // Saat yönünün tersine 90 (veya 270)
                    break;
                case 8:
                    $image = imagerotate($image, 90, 0); // Saat yönünde 90
                    break;
            }
        }
    }
    // ------------------------------------------------

    // PNG ve GIF şeffaflığını koru (Döndürme işleminden sonra uygulanmalı)
    imagepalettetotruecolor($image);
    imagealphablending($image, true);
    imagesavealpha($image, true);

    // WebP olarak kaydet
    $result = imagewebp($image, $destination, $quality);
    
    // Belleği temizle
    imagedestroy($image);

    return $result;
}

// --- İŞLEMLER ---

// 1. Çoklu Resim Yükle (WEBP DÖNÜŞÜMLÜ)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_image'])) {
    
    if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
        
        $uploadDir = '../uploads/gallery/';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

        $rank = (int)$_POST['rank'];
        $uploadedCount = 0;
        $totalFiles = count($_FILES['images']['name']);
        
        for ($i = 0; $i < $totalFiles; $i++) {
            if ($_FILES['images']['error'][$i] == 0) {
                
                $fileTmpName = $_FILES['images']['tmp_name'][$i];
                
                // Yeni isim (Uzantı artık .webp olacak)
                $newFileName = 'gallery_' . time() . '_' . uniqid() . '.webp';
                $destination = $uploadDir . $newFileName;
                
                // Fonksiyonu çağır ve WebP olarak kaydet
                if (uploadAsWebP($fileTmpName, $destination, 80)) {
                    // Veritabanı Kayıt
                    $db->prepare("INSERT INTO gallery (image_path, rank) VALUES (?, ?)")->execute([$newFileName, $rank]);
                    $uploadedCount++;
                }
            }
        }
        
        if ($uploadedCount > 0) {
            header("Location: gallery.php?status=uploaded&count=" . $uploadedCount); 
            exit;
        }
    }
}

// 2. Resim Sil
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    
    $q = $db->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $q->execute([$id]);
    $img = $q->fetchColumn();
    
    if ($img && file_exists("../uploads/gallery/$img")) {
        unlink("../uploads/gallery/$img");
    }
    
    $db->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
    header("Location: gallery.php?status=deleted"); exit;
}

// Resimleri Listele
$images = $db->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Yönetimi - Sıtkı Usta</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php require_once 'inc/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light">
        <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid p-4">
            <h2 class="mb-4">📷 Galeri Yönetimi</h2>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'uploaded'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fa-solid fa-check-circle me-2"></i> 
                    <?php echo isset($_GET['count']) ? $_GET['count'] . ' resim WebP formatına çevrilip yüklendi.' : 'Resimler yüklendi.'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    <i class="fa-solid fa-images me-2"></i> Çoklu Resim Ekle (Otomatik WebP Dönüşümü)
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">Resimler Seç (JPG, PNG)</label>
                            <input type="file" name="images[]" class="form-control" required accept="image/*" multiple>
                       
                        </div>
                       
                        <div class="col-md-3">
                            <button type="submit" name="upload_image" class="btn btn-success w-100">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Yükle ve Dönüştür
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-3">
                <?php foreach($images as $img): ?>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="card h-100 shadow-sm position-relative">
                        <div style="height: 150px; overflow: hidden;">
                            <img src="../uploads/gallery/<?php echo $img['image_path']; ?>" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="card-body p-2 text-center">
                            <small class="text-muted" style="font-size: 10px;"><?php echo $img['image_path']; ?></small>
                            <a href="gallery.php?delete_id=<?php echo $img['id']; ?>" 
                               class="btn btn-danger btn-sm w-100 mt-2" 
                               onclick="return confirm('Bu resmi silmek istiyor musunuz?');">
                                <i class="fa-solid fa-trash"></i> Sil
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(count($images) == 0): ?>
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fa-regular fa-images fs-1 mb-3"></i>
                        <p>Galeri boş.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>