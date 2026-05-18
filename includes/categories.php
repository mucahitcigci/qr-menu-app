<?php
// Sadece Ana Kategorileri Çekiyoruz (parent_id = 0)
$categories = $db->query("SELECT * FROM categories WHERE is_deleted = 0 AND parent_id = 0 ORDER BY rank ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="category-strip">
    
    <?php foreach($categories as $cat): ?>
    <a href="qr/menu.php?cat_id=<?php echo $cat['id']; ?>" class="cat-item">
        <div class="cat-circle">
            <?php if($cat['image']): ?>
                <img src="uploads/<?php echo $cat['image']; ?>" alt="<?php echo $cat['name']; ?>">
            <?php else: ?>
                <i class="fa-solid fa-utensils text-success fs-3"></i>
            <?php endif; ?>
        </div>
        <span class="cat-name"><?php echo $cat['name']; ?></span>
    </a>
    <?php endforeach; ?>

</section>