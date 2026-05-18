<div class="product-card">
    <div class="prod-img-box">
        <?php if($prod['image']): ?>
            <img src="../uploads/<?php echo $prod['image']; ?>">
        <?php else: ?>
            <img src="https://via.placeholder.com/150?text=Yemek">
        <?php endif; ?>
    </div>
    <div class="prod-info">
        <div class="fw-bold text-dark"><?php echo $prod['name']; ?></div>
        <div class="small text-muted mb-1"><?php echo $prod['description']; ?></div>
        <div class="d-flex justify-content-between align-items-center">
            <span class="prod-price"><?php echo number_format($prod['price'], 2); ?> ₺</span>
            <button class="btn-add shadow-sm" onclick="addToCart(
                <?php echo $prod['id']; ?>, 
                '<?php echo addslashes($prod['name']); ?>', 
                <?php echo $prod['price']; ?>
            )"><i class="fa-solid fa-plus"></i></button>
        </div>
    </div>
</div>