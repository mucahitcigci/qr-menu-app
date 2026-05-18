<?php
session_start();
require_once '../core/db.php';

// Dil Seçimi
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'tr';
}
require_once "languages/" . $_SESSION['lang'] . ".php";

// Restoran ve Developer Bilgileri
$restaurantName = "QR Menu"; 
$developerName  = "Artchille Digital"; 
$developerLink  = "https://www.artchille.com"; 
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $restaurantName; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="body-index">

    <div class="bg-overlay"></div>

   <div class="welcome-card">
    <div class="logo-wrapper">
        <img src="assets/image/logo.webp" alt="QR Menu" style="max-width: 120px; height: auto; object-fit: contain;">
    </div>


        <!-- <h1 class="brand-title"><?php // echo $restaurantName; ?></h1> -->
        <p class="brand-slogan">Damak Tadınızın En Tatlı Adresi</p>

        <div class="lang-switch">
            <a href="?lang=tr" class="lang-btn <?php echo $_SESSION['lang'] == 'tr' ? 'active' : ''; ?>">
                <img src="https://flagcdn.com/20x15/tr.png" style="vertical-align: middle; margin-right:5px;"> Türkçe
            </a>
            <a href="?lang=en" class="lang-btn <?php echo $_SESSION['lang'] == 'en' ? 'active' : ''; ?>">
                <img src="https://flagcdn.com/20x15/gb.png" style="vertical-align: middle; margin-right:5px;"> English
            </a>
        </div>

        <a href="menu.php" class="btn btn-start text-decoration-none btn-beige">
            <?php echo isset($lang['view_menu']) ? $lang['view_menu'] : 'MENÜYÜ İNCELE'; ?> <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
        
        <div class="mt-4">
            <a href="#" class="text-white mx-2 opacity-50 hover-gold"><i class="fa-brands fa-instagram fa-lg"></i></a>
            <a href="#" class="text-white mx-2 opacity-50 hover-gold"><i class="fa-brands fa-whatsapp fa-lg"></i></a>
            <a href="#" class="text-white mx-2 opacity-50 hover-gold"><i class="fa-solid fa-location-dot fa-lg"></i></a>
        </div>
    </div>

    <div class="footer-info">
        &copy; <?php echo date("Y"); ?> <?php echo $restaurantName; ?>. Tüm hakları saklıdır.<br>
        Developed by <a href="<?php echo $developerLink; ?>" target="_blank"><?php echo $developerName; ?></a>
    </div>

</body>
</html>