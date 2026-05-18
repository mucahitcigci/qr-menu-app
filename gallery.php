<?php 
require_once 'core/db.php'; 
// Resimleri veritabanından çek
$settings = $db->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
$gallery = $db->query("SELECT * FROM gallery ORDER BY rank ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Sıtkı Usta</title>
    
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
    
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        .gallery-item {
            display: block;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        
        /* Kare şeklinde kırpma (Crop) */
        .gallery-item img {
            width: 100%;
            height: 250px; /* Tüm resimler aynı yükseklikte */
            object-fit: cover; /* Resmi kutuya sığdırır, taşanı gizler */
            transition: transform 0.5s ease;
        }

        /* Hover Efekti */
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1); /* Resim hafifçe yaklaşır */
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.3);
            opacity: 0;
            transition: opacity 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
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
    </style>
</head>
 <?php require_once 'includes/head.php'; ?>
<body>

     <?php require_once 'includes/header.php'; ?>
 <section class="page-header">
        <div class="container">
            <h1 class="page-title animate__animated animate__fadeInDown">QR Menu Galeri</h1>
            <p class="lead">Sizden gelenlerle mutfakta.</p>
        </div>
    </section>
 

    <div class="container mb-5">
        <div class="row g-4">
            
            <?php foreach($gallery as $img): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="uploads/gallery/<?php echo $img['image_path']; ?>" 
                   class="gallery-item" 
                   data-fancybox="gallery" 
                   data-caption="Sıtkı Usta Lezzetleri">
                   
                   <img src="uploads/gallery/<?php echo $img['image_path']; ?>" alt="Galeri Resmi">
                    
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus text-white fs-2"></i>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>

            <?php if(count($gallery) == 0): ?>
                <div class="col-12 text-center py-5 text-muted">
                    <i class="fa-regular fa-images fs-1 mb-3"></i>
                    <p>Henüz galeriye resim eklenmemiş.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>

  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // Fancybox'ı başlat
        Fancybox.bind("[data-fancybox]", {
            // Ayarlar (Opsiyonel)
            Thumbs : {
                type: "modern"
            }
        });
    </script>
      <?php require_once 'includes/footer.php'; ?>
</body>
</html>