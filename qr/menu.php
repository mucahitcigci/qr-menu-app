<?php
session_start();
require_once '../core/db.php';

// Dil Seçimi ve Varsayılanlar
if (!isset($_SESSION['lang'])) $_SESSION['lang'] = 'tr';
require_once "languages/" . $_SESSION['lang'] . ".php";
$restaurantName = "QR Menu";

// --------------------------------------------------------------------------
// NAVİGASYON MANTIĞI
// --------------------------------------------------------------------------
$cat_id = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;
$sub_id = isset($_GET['sub_id']) ? (int)$_GET['sub_id'] : 0;

$backLink = "";
$pageTitle = $restaurantName;
$currentLevel = "main"; 

if ($sub_id > 0) {
    // 3. SEVİYE: Alt Kategorinin İçindeki Ürünler
    $currentLevel = "products";
    $stmt = $db->prepare("SELECT name, parent_id FROM categories WHERE id = ?");
    $stmt->execute([$sub_id]);
    $currentCatInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    $pageTitle = $currentCatInfo['name'];
    $backLink = "?cat_id=" . $currentCatInfo['parent_id'];

} elseif ($cat_id > 0) {
    // 2. SEVİYE: Ana Kategoriye Tıklandı
    // BURADA KARAR VERECEĞİZ: Alt kategori mi gösterelim, direkt ürün mü?
    
    // Önce Kategori Adını Al
    $stmt = $db->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->execute([$cat_id]);
    $pageTitle = $stmt->fetchColumn();
    $backLink = "menu.php"; 

    // Alt kategori var mı kontrol et
    $checkSub = $db->prepare("SELECT count(*) FROM categories WHERE parent_id = ? AND is_deleted = 0");
    $checkSub->execute([$cat_id]);
    $hasSubCategories = $checkSub->fetchColumn() > 0;

    if ($hasSubCategories) {
        $currentLevel = "sub_categories"; // Alt kategorileri listele
    } else {
        $currentLevel = "direct_products"; // Direkt ürünleri listele
    }

} else {
    // 1. SEVİYE: Ana Sayfa
    $currentLevel = "main";
    $pageTitle = $restaurantName;
    $backLink = "../index.php"; 
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    
</head>
<body class="body-menu">

    <div class="app-navbar">
        <div class="d-flex align-items-center">
            <?php if($currentLevel != 'main'): ?>
                <a href="<?php echo $backLink; ?>" class="arrow-beige me-3 fs-5"><i class="fa-solid fa-arrow-left"></i></a>
            <?php endif; ?>
            <h1 class="nav-title"><?php echo $pageTitle; ?></h1>
        </div>
        <div class="dropdown">
            <button class="btn btn-light btn-sm rounded-pill border" type="button" data-bs-toggle="dropdown">
                🌐 <?php echo strtoupper($_SESSION['lang']); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="?lang=tr&cat_id=<?php echo $cat_id; ?>&sub_id=<?php echo $sub_id; ?>">Türkçe</a></li>
                <li><a class="dropdown-item" href="?lang=en&cat_id=<?php echo $cat_id; ?>&sub_id=<?php echo $sub_id; ?>">English</a></li>
            </ul>
        </div>
    </div>

    <div class="container mt-3">

        <?php if($currentLevel == 'main'): ?>
            <div class="row g-3">
                <?php 
                $mainCats = $db->query("SELECT * FROM categories WHERE parent_id = 0 AND is_deleted = 0 ORDER BY rank ASC")->fetchAll(PDO::FETCH_ASSOC);
                foreach($mainCats as $cat): 
                ?>
                <div class="col-6 col-md-4">
                    <a href="?cat_id=<?php echo $cat['id']; ?>" class="category-card">
                        <div class="cat-img-wrapper">
                            <?php if($cat['image']): ?>
                                <img src="../uploads/<?php echo $cat['image']; ?>" class="cat-img">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x300?text=Sıtki+Usta" class="cat-img">
                            <?php endif; ?>
                            <div class="cat-overlay"><div class="cat-title"><?php echo $cat['name']; ?></div></div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if($currentLevel == 'sub_categories'): ?>
            <div class="row g-3">
                <?php 
                $subCats = $db->prepare("SELECT * FROM categories WHERE parent_id = ? AND is_deleted = 0 ORDER BY rank ASC");
                $subCats->execute([$cat_id]);
                $subs = $subCats->fetchAll(PDO::FETCH_ASSOC);

                foreach($subs as $cat): 
                ?>
                <div class="col-6 col-md-4">
                    <a href="?cat_id=<?php echo $cat_id; ?>&sub_id=<?php echo $cat['id']; ?>" class="category-card">
                        <div class="cat-img-wrapper">
                            <?php if($cat['image']): ?>
                                <img src="../uploads/<?php echo $cat['image']; ?>" class="cat-img">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x300?text=Menu" class="cat-img">
                            <?php endif; ?>
                            <div class="cat-overlay"><div class="cat-title"><?php echo $cat['name']; ?></div></div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if($currentLevel == 'direct_products'): ?>
            <div class="product-list">
                <?php 
                // Burada parent_id'si olmayan direkt ana kategoriye bağlı ürünleri çekiyoruz
                $prods = $db->prepare("SELECT * FROM products WHERE category_id = ? AND is_deleted = 0 ORDER BY rank ASC");
                $prods->execute([$cat_id]); // cat_id kullanıyoruz
                $products = $prods->fetchAll(PDO::FETCH_ASSOC);

                if(count($products) == 0) echo '<div class="text-center text-muted mt-5">Bu kategoride henüz ürün yok.</div>';

                foreach($products as $prod): include 'inc/product_card_template.php'; endforeach; 
                ?>
            </div>
        <?php endif; ?>

        <?php if($currentLevel == 'products'): ?>
            <div class="product-list">
                <?php 
                $prods = $db->prepare("SELECT * FROM products WHERE category_id = ? AND is_deleted = 0 ORDER BY rank ASC");
                $prods->execute([$sub_id]); // sub_id kullanıyoruz
                $products = $prods->fetchAll(PDO::FETCH_ASSOC);

                if(count($products) == 0) echo '<div class="text-center text-muted mt-5">Bu kategoride ürün bulunamadı.</div>';

                foreach($products as $prod): include 'inc/product_card_template.php'; endforeach;
                ?>
            </div>
        <?php endif; ?>

    </div>

    <div id="fabCart" class="fab-cart" data-bs-toggle="modal" data-bs-target="#cartModal" style="display:none;">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>Seçimlerim</span>
        <div class="cart-count" id="cartCount">0</div>
    </div>

    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold">🧾 Seçimlerim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="cartItemsWrapper"><div class="text-center text-muted py-4">Listeniz boş.</div></div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center bg-light">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearCart()">
                        <i class="fa-solid fa-trash-can"></i> Temizle
                    </button>
                    <div class="fw-bold fs-5 text-success" id="cartTotal">0.00 ₺</div>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
                </div>
            </div>
        </div>
    </div>
<?php
    // --- SON FİYAT GÜNCELLEME TARİHİNİ ÇEK ---
    // Veritabanındaki ürünlerden en son güncellenen (updated_at) tarihini alır.
    $lastUpdateCheck = $db->query("SELECT updated_at FROM products WHERE is_deleted = 0 ORDER BY updated_at DESC LIMIT 1");
    $lastDateRaw = $lastUpdateCheck->fetchColumn();

    // Tarihi Formatla (Örn: 06.02.2026)
    // Eğer veritabanında tarih yoksa bugünün tarihini gösterir.
    $displayDate = $lastDateRaw ? date("d.m.Y", strtotime($lastDateRaw)) : date("d.m.Y");
    ?>

    <div class="container-fluid mt-5 pb-4">
        <div class="text-center text-muted opacity-75" style="font-size: 0.8rem;">
            
            <div class="mb-1">
                Yazılım & Tasarım: <strong class="text-dark"> <a href="https://www.artchille.com" style="text-decoration:none;" target="_blank"> Artchille Digital</a></strong>
            </div>

            <div class="d-inline-flex align-items-center bg-light px-3 py-1 rounded-pill border">
                <i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>
                <span>Fiyat Güncelleme: <strong><?php echo $displayDate; ?></strong></span>
            </div>

            <div class="mt-2 small">
                &copy; <?php echo date("Y"); ?> Tüm hakları saklıdır.
            </div>
        </div>
    </div>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            try {
                let raw = localStorage.getItem('sitkiUstaCart');
                if(raw) { let c = JSON.parse(raw); if(c.length > 0 && !c[0].hasOwnProperty('qty')) localStorage.removeItem('sitkiUstaCart'); }
            } catch(e) { localStorage.removeItem('sitkiUstaCart'); }
            renderCart();
        });

        function addToCart(id, name, price) {
            let cart = JSON.parse(localStorage.getItem('sitkiUstaCart')) || [];
            let existingItem = cart.find(item => item.id == id);
            if (existingItem) { existingItem.qty += 1; } else { cart.push({ id: id, name: name, price: price, qty: 1 }); }
            localStorage.setItem('sitkiUstaCart', JSON.stringify(cart));
            renderCart();
        }

        function updateItemQty(id, change) {
            let cart = JSON.parse(localStorage.getItem('sitkiUstaCart')) || [];
            let itemIndex = cart.findIndex(item => item.id == id);
            if (itemIndex > -1) {
                let newQty = cart[itemIndex].qty + change;
                if (newQty > 0) { cart[itemIndex].qty = newQty; } else { cart.splice(itemIndex, 1); }
            }
            localStorage.setItem('sitkiUstaCart', JSON.stringify(cart));
            renderCart();
        }

        function clearCart() {
            if(confirm('Tüm listeyi silmek istediğinize emin misiniz?')) { localStorage.removeItem('sitkiUstaCart'); renderCart(); }
        }

        function renderCart() {
            let cart = JSON.parse(localStorage.getItem('sitkiUstaCart')) || [];
            let wrapper = document.getElementById('cartItemsWrapper');
            let countBadge = document.getElementById('cartCount');
            let fabBtn = document.getElementById('fabCart');
            let totalSpan = document.getElementById('cartTotal');
            let totalItemCount = cart.reduce((acc, item) => acc + item.qty, 0);

            if (totalItemCount > 0) { fabBtn.style.display = "flex"; countBadge.innerText = totalItemCount; } else { fabBtn.style.display = "none"; }

            if (cart.length === 0) {
                wrapper.innerHTML = '<div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted"><i class="fa-solid fa-basket-shopping fs-1 mb-3 opacity-25"></i><p>Listeniz henüz boş.</p></div>';
                totalSpan.innerText = "0.00 ₺";
                return;
            }
                 
            let html = '';
            let totalPrice = 0;
            cart.forEach(item => {
                let itemTotal = parseFloat(item.price) * item.qty;
                totalPrice += itemTotal;
                html += `<div class="cart-item-row d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom"><div style="flex: 1;"><div class="fw-bold text-dark">${item.name}</div><div class="text-muted small">${parseFloat(item.price).toFixed(2)} ₺ ${item.qty > 1 ? '<span class="fw-bold text-dark ms-1">→ ' + itemTotal.toFixed(2) + ' ₺</span>' : ''}</div></div><div class="d-flex align-items-center bg-light rounded-pill border px-1 py-1"><button class="btn btn-sm btn-link text-danger text-decoration-none px-2" onclick="updateItemQty(${item.id}, -1)"><i class="fa-solid fa-minus"></i></button><span class="fw-bold px-2 text-dark" style="min-width:30px; text-align:center;">${item.qty}</span><button class="btn btn-sm btn-link text-success text-decoration-none px-2" onclick="updateItemQty(${item.id}, 1)"><i class="fa-solid fa-plus"></i></button></div></div>`;
            });
            wrapper.innerHTML = html;
            totalSpan.innerText = totalPrice.toFixed(2) + " ₺";
        }
    </script>
</body>
</html>
 
<?php
  /*
  Dosya: qr/inc/product_card_template.php
  İçerik:
  */
?>