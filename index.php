<?php
session_start();
require_once 'core/db.php';

// Ayarları Çek
$settings = $db->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

// Bakım Modu Kontrolü
if (($settings['maintenance_mode'] ?? 0) && !isset($_SESSION['admin_id'])) {
    die("<div style='text-align:center; padding:50px;'><h1>🚧 Bakımdayız</h1><p>Kısa bir süre sonra döneceğiz.</p></div>");
}
?>
<!DOCTYPE html>
<html lang="tr">
    
    <?php require_once 'includes/head.php'; ?>

<body>

    <?php require_once 'includes/header.php'; ?>

    <?php require_once 'includes/slider.php'; ?>

    <?php require_once 'includes/categories.php'; ?>

    <?php require_once 'includes/why_us.php'; ?>

    <?php require_once 'includes/products.php'; ?>

    <?php require_once 'includes/footer.php'; ?>

</body>
</html>