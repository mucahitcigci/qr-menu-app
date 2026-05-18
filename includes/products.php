<?php
// Şefin seçimi varsa onları, yoksa son eklenenleri al
$products = $db->query("SELECT * FROM products WHERE is_deleted = 0 AND is_featured = 1 ORDER BY rank ASC LIMIT 9")->fetchAll(PDO::FETCH_ASSOC);
if(count($products) < 3) {
    $products = $db->query("SELECT * FROM products WHERE is_deleted = 0 ORDER BY id DESC LIMIT 9")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<section class="pattern-beige pb-5" id="flavors">
    
    <div class="pattern-title-section">
        <h2 class="pattern-title-text" style=" font-size: 3rem; color: var(--primary-color)">Lezzetlerimiz</h2>
    </div>
    
    <div class="container">
        <div class="row g-4"> 
            <?php foreach($products as $prod): ?>
            
            <div class="col-12 col-md-4 col-lg-4">
                
                <div class="product-grid-card">
                    <div class="pg-img-box">
                        <?php if($prod['image']): ?>
                            <img src="uploads/<?php echo $prod['image']; ?>" alt="<?php echo $prod['name']; ?>">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">Resim Yok</div>
                        <?php endif; ?>
                    </div>
                    <a href="qr/menu.php" class="pg-btn"><?php echo $prod['name']; ?></a>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>