<?php
session_start();
require_once '../core/db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
$view = isset($_GET['view']) && $_GET['view'] == 'trash' ? 'trash' : 'active';

// --- FONKSİYON: RESMİ WEBP'YE ÇEVİR VE SIKIŞTIR ---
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

// 1. TOPLU GÜNCELLEME İŞLEMİ
if (isset($_POST['bulk_update_products'])) {
    $updates = json_decode($_POST['products'], true);
    
    if (is_array($updates) && count($updates) > 0) {
        $sql = "UPDATE products SET 
                rank = ?, 
                category_id = ?, 
                name = ?, 
                description = ?, 
                price = ?, 
                updated_by = ? 
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        
        foreach ($updates as $item) {
            $stmt->execute([
                (int)$item['rank'],
                (int)$item['category_id'],
                trim($item['name']),
                trim($item['description']),
                (float)$item['price'],
                $_SESSION['admin_id'],
                (int)$item['id']
            ]);
        }
        header("Location: products.php?status=bulk_updated"); exit;
    } else {
        header("Location: products.php?status=no_changes"); exit;
    }
}

// 2. Çöpe At
if (isset($_GET['soft_delete_id'])) {
    $id = (int)$_GET['soft_delete_id'];
    $db->prepare("UPDATE products SET is_deleted = 1 WHERE id = ?")->execute([$id]);
    header("Location: products.php?status=trashed"); exit;
}

// 3. Geri Yükle
if (isset($_GET['restore_id'])) {
    $id = (int)$_GET['restore_id'];
    $db->prepare("UPDATE products SET is_deleted = 0 WHERE id = ?")->execute([$id]);
    header("Location: products.php?view=trash&status=restored"); exit;
}

// 4. Kalıcı Sil
if (isset($_GET['permanent_delete_id'])) {
    $id = (int)$_GET['permanent_delete_id'];
    $q = $db->prepare("SELECT image FROM products WHERE id = ?"); $q->execute([$id]); $img = $q->fetchColumn();
    if ($img && file_exists("../uploads/$img")) unlink("../uploads/$img");
    $db->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header("Location: products.php?view=trash&status=deleted_permanently"); exit;
}

// 5. Şefin Seçimi Toggle
if (isset($_GET['toggle_featured'])) {
    $id = (int)$_GET['toggle_featured'];
    $db->prepare("UPDATE products SET is_featured = NOT is_featured WHERE id = ?")->execute([$id]);
    header("Location: products.php"); exit;
}

// POST İşlemleri (Tekli Ekleme/Güncelleme)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // YENİ ÜRÜN EKLEME (WebP Dönüşümlü)
    if (isset($_POST['add_product'])) {
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = '../uploads/';
            // Benzersiz isim oluştur ve sonuna .webp ekle
            $fileName = time() . '_' . uniqid() . '.webp';
            $destination = $uploadDir . $fileName;
            
            // Resmi işle ve kaydet
            if (uploadAsWebP($_FILES['image']['tmp_name'], $destination)) {
                $imagePath = $fileName;
            }
        }
        
        $sql = "INSERT INTO products (category_id, name, description, price, image, rank, is_deleted, created_by) VALUES (?, ?, ?, ?, ?, ?, 0, ?)";
        
        $db->prepare($sql)->execute([
            (int)$_POST['category_id'], 
            trim($_POST['name']), 
            trim($_POST['description']), 
            (float)$_POST['price'], 
            $imagePath, 
            (int)$_POST['rank'],
            $_SESSION['admin_id']
        ]);
        
        header("Location: products.php?status=added"); exit;
    }

    // ÜRÜN GÜNCELLEME (WebP Dönüşümlü)
    if (isset($_POST['update_product'])) {
        $id = (int)$_POST['product_id'];
        
        $q = $db->prepare("SELECT image FROM products WHERE id = ?"); 
        $q->execute([$id]); 
        $oldImage = $q->fetchColumn(); 
        $imagePath = $oldImage;

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = '../uploads/'; 
            $fileName = time() . '_' . uniqid() . '.webp';
            $destination = $uploadDir . $fileName;

            // Yeni resmi işle ve kaydet
            if (uploadAsWebP($_FILES['image']['tmp_name'], $destination)) {
                $imagePath = $fileName; 
                // Eski resmi sil
                if ($oldImage && file_exists("../uploads/$oldImage")) unlink("../uploads/$oldImage");
            }
        }

        $sql = "UPDATE products SET category_id=?, name=?, description=?, price=?, updated_by=?, image=?, rank=? WHERE id=?";
        
        $db->prepare($sql)->execute([
            (int)$_POST['category_id'], 
            trim($_POST['name']), 
            trim($_POST['description']), 
            (float)$_POST['price'], 
            $_SESSION['admin_id'],
            $imagePath, 
            (int)$_POST['rank'], 
            $id
        ]);
        
        header("Location: products.php?status=updated"); exit;
    }
}

$categories = $db->query("SELECT * FROM categories WHERE is_deleted = 0 ORDER BY parent_id ASC, rank ASC")->fetchAll(PDO::FETCH_ASSOC);
function getCategoryTree($categories, $parentId = 0, $indent = '') {
    $html = '';
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parentId) {
            $html .= '<option value="'.$cat['id'].'">'.$indent.' '.$cat['name'].'</option>';
            $html .= getCategoryTree($categories, $cat['id'], $indent . '-- ');
        }
    } return $html;
}

$categoryOptionsHtml = getCategoryTree($categories);

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürünler - Sıdkı Usta</title>
        <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bulk-input { background: transparent; border: none; padding: 2px; width: 100%; }
        .editing .bulk-input { background: #fff; border: 1px solid #ced4da; padding: 5px; border-radius: 4px; }
        .editing select.bulk-input {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 16px 12px; padding-right: 2rem;
        }
        select.bulk-input { -webkit-appearance: none; -moz-appearance: none; appearance: none; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php require_once 'inc/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light d-flex flex-column min-vh-100">
            <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h2 class="mb-2 mb-md-0"><?php echo ($view == 'trash') ? '🗑️ Silinen Ürünler' : '🍔 Ürün Yönetimi'; ?></h2>
                <div>
                    <?php if($view == 'active'): ?>
                        <a href="products.php?view=trash" class="btn btn-secondary btn-sm mb-2 mb-md-0">
                            <i class="fa-solid fa-trash"></i> Çöp (<?php echo $db->query("SELECT count(*) FROM products WHERE is_deleted=1")->fetchColumn(); ?>)
                        </a>
                        <button class="btn btn-primary btn-sm mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fa-solid fa-plus"></i> Yeni Ekle
                        </button>
                        <button type="button" class="btn btn-warning text-white btn-sm mb-2 mb-md-0" id="btnEnableEdit" onclick="enableBulkEdit()">
                            <i class="fa-solid fa-list-check"></i> Toplu Düzenle
                        </button>
                        <button type="button" class="btn btn-success btn-sm mb-2 mb-md-0" id="btnSavePrices" onclick="saveBulkUpdates()" style="display:none;">
                            <i class="fa-solid fa-save"></i> Kaydet
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm mb-2 mb-md-0" id="btnCancelEdit" onclick="cancelBulkEdit()" style="display:none;">
                            <i class="fa-solid fa-times"></i> İptal
                        </button>
                    <?php else: ?>
                        <a href="products.php" class="btn btn-outline-secondary btn-sm">⬅️ Geri Dön</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($view == 'active'): ?>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-search text-muted"></i></span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Ürün ara...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select id="categoryFilter" class="form-select"><option value="all">Tüm Kategoriler</option><?php echo $categoryOptionsHtml; ?></select>
                        </div>
                        <div class="col-md-3">
                            <select id="statusFilter" class="form-select"><option value="all">Tüm Durumlar</option><option value="featured">⭐ Şefin Seçimi</option><option value="standard">Standart</option></select>
                        </div>
                        <div class="col-md-2">
                            <select id="rowsPerPage" class="form-select"><option value="20">20 Göster</option><option value="50">50 Göster</option><option value="100">100 Göster</option></select>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'bulk_updated'): ?>
                    <div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-check-double me-2"></i> Ürünler güncellendi.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php elseif($_GET['status'] == 'trashed'): ?>
                    <div class="alert alert-warning alert-dismissible fade show"><i class="fa-solid fa-trash me-2"></i> Ürün çöp kutusuna taşındı.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php elseif($_GET['status'] == 'added'): ?>
                    <div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-check me-2"></i> Ürün başarıyla eklendi (WebP).<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php elseif($_GET['status'] == 'updated'): ?>
                    <div class="alert alert-primary alert-dismissible fade show"><i class="fa-solid fa-pen me-2"></i> Ürün güncellendi (WebP).<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0" id="productTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" width="70">Sıra</th>
                                <th>Resim</th>
                                <th>Ürün Adı & Açıklama</th>
                                <th width="200">Kategori</th>
                                <th width="120">Fiyat</th>
                                <th>Durum</th>
                                <th>İşlem Yapan</th>
                                <th class="text-end pe-4">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
    <?php
    $selectCols = "p.*, c.name as category_name, c.parent_id as cat_parent_id, creator.username as creator_name, editor.username as editor_name";
    $joins = "LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN admins creator ON p.created_by = creator.id LEFT JOIN admins editor ON p.updated_by = editor.id";

    if ($view == 'trash') {
        $sql = "SELECT $selectCols FROM products p $joins WHERE p.is_deleted = 1 ORDER BY c.rank ASC, p.rank ASC";
    } else {
        $sql = "SELECT $selectCols FROM products p $joins WHERE p.is_deleted = 0 ORDER BY c.rank ASC, p.rank ASC";
    }

    $products = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $prod): 
        $lowerName = mb_strtolower($prod['name'], 'UTF-8');
        $rowCategoryOptions = str_replace('value="'.$prod['category_id'].'"', 'value="'.$prod['category_id'].'" selected', $categoryOptionsHtml);
    ?>
        <tr class="<?php echo ($view=='trash') ? 'table-danger' : ''; ?> search-item" 
            data-id="<?php echo $prod['id']; ?>"
            data-name="<?php echo $lowerName; ?>" 
            data-cat-id="<?php echo $prod['category_id']; ?>" 
            data-parent-id="<?php echo $prod['cat_parent_id']; ?>" 
            data-featured="<?php echo $prod['is_featured']; ?>">
            
            <td class="ps-4"><input type="number" class="bulk-input form-control-sm text-center" data-field="rank" value="<?php echo $prod['rank']; ?>" disabled></td>
            
            <td><?php if($prod['image']) echo '<img src="../uploads/'.$prod['image'].'" width="50" height="50" class="rounded object-fit-cover">'; ?></td>
            
            <td>
                <input type="text" class="bulk-input fw-bold" data-field="name" value="<?php echo $prod['name']; ?>" disabled>
                <input type="text" class="bulk-input text-muted small" data-field="description" value="<?php echo $prod['description']; ?>" disabled placeholder="Açıklama...">
            </td>
            
            <td><select class="bulk-input form-select-sm" data-field="category_id" disabled><?php echo $rowCategoryOptions; ?></select></td>
            
            <td class="fw-bold text-success">
                <div class="input-group input-group-sm flex-nowrap">
                    <input type="number" step="0.01" class="bulk-input form-control-sm text-end" data-field="price" value="<?php echo $prod['price']; ?>" disabled>
                    <span class="input-group-text border-0 bg-transparent ps-1">₺</span>
                </div>
            </td>
            
            <td><?php if($view == 'active'): ?><a href="products.php?toggle_featured=<?php echo $prod['id']; ?>" class="text-decoration-none"><?php echo $prod['is_featured'] ? '<span class="badge bg-warning text-dark">⭐ Şef</span>' : '<span class="badge bg-secondary bg-opacity-25 text-dark">Standart</span>'; ?></a><?php endif; ?></td> 
            
            <td>
                <div style="font-size: 0.75rem; line-height: 1.3;">
                    <?php if(!empty($prod['creator_name'])): ?>
                        <div class="text-muted"><i class="fa-solid fa-plus-circle text-primary" style="font-size: 0.6rem;"></i> Ekleyen: <strong class="text-dark"><?php echo htmlspecialchars($prod['creator_name']); ?></strong></div>
                    <?php endif; ?>
                    <?php if(!empty($prod['editor_name'])): ?>
                        <div class="text-muted mt-1"><i class="fa-solid fa-pen text-warning" style="font-size: 0.6rem;"></i> Güncel.: <strong class="text-dark"><?php echo htmlspecialchars($prod['editor_name']); ?></strong></div>
                    <?php endif; ?>
                </div>
            </td>
            
            <td class="text-end pe-4">
                <?php if($view == 'active'): ?>
                    <button class="btn btn-sm btn-outline-warning border-0 edit-btn" data-id="<?php echo $prod['id']; ?>" data-name="<?php echo $prod['name']; ?>" data-cat="<?php echo $prod['category_id']; ?>" data-price="<?php echo $prod['price']; ?>" data-desc="<?php echo $prod['description']; ?>" data-rank="<?php echo $prod['rank']; ?>" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-solid fa-pen"></i></button>
                    <a href="products.php?soft_delete_id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Çöpe atılsın mı?');"><i class="fa-solid fa-trash"></i></a>
                <?php else: ?>
                    <a href="products.php?restore_id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-recycle"></i></a>
                    <a href="products.php?permanent_delete_id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-dark" onclick="return confirm('Kalıcı sil!');"><i class="fa-solid fa-ban"></i></a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div id="noResults" class="text-center py-5 text-muted" style="display:none;"><p>Ürün bulunamadı.</p></div>
                </div>
                
                <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                    <div class="text-muted small">Toplam <span id="totalItems">0</span> kayıttan <span id="showingStart">0</span> - <span id="showingEnd">0</span> arası gösteriliyor.</div>
                    <nav><ul class="pagination pagination-sm mb-0 justify-content-end" id="paginationControls"></ul></nav>
                </div>
            </div>
        </div>
        <?php require_once 'inc/footer.php'; ?>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header"><h5 class="modal-title">Yeni Ürün</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Kategori</label><select name="category_id" class="form-select" required><option value="">Seçiniz...</option><?php echo getCategoryTree($categories); ?></select></div>
                    <div class="mb-3"><label>Ad</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>Fiyat</label><input type="number" step="0.01" name="price" class="form-control" required></div>
                    <div class="mb-3"><label>Açıklama</label><textarea name="description" class="form-control"></textarea></div>
                    <div class="mb-3"><label>Resim </label><input type="file" name="image" class="form-control"></div>
                    <div class="mb-3"><label>Sıralama</label><input type="number" name="rank" class="form-control" value="0"></div>
                    <input type="hidden" name="add_product" value="1">
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Kaydet</button></div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header"><h5 class="modal-title">Ürün Düzenle</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="edit_prod_id">
                    <div class="mb-3"><label>Kategori</label><select name="category_id" id="edit_cat_id" class="form-select" required><?php echo getCategoryTree($categories); ?></select></div>
                    <div class="mb-3"><label>Ad</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                    <div class="mb-3"><label>Fiyat</label><input type="number" step="0.01" name="price" id="edit_price" class="form-control" required></div>
                    <div class="mb-3"><label>Açıklama</label><textarea name="description" id="edit_desc" class="form-control"></textarea></div>
                    <div class="mb-3"><label>Sıralama</label><input type="number" name="rank" id="edit_rank" class="form-control"></div>
                    <div class="mb-3"><label>Resim (WebP Dönüşür)</label><input type="file" name="image" class="form-control"></div>
                    <input type="hidden" name="update_product" value="1">
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-warning">Güncelle</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('editModal').addEventListener('show.bs.modal', event => {
        const btn = event.relatedTarget;
        document.getElementById('edit_prod_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_name').value = btn.getAttribute('data-name');
        document.getElementById('edit_cat_id').value = btn.getAttribute('data-cat');
        document.getElementById('edit_price').value = btn.getAttribute('data-price');
        document.getElementById('edit_desc').value = btn.getAttribute('data-desc');
        document.getElementById('edit_rank').value = btn.getAttribute('data-rank');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        const rowsPerPageSelect = document.getElementById('rowsPerPage');
        
        const allRows = Array.from(document.querySelectorAll('.search-item'));
        
        let filteredRows = [];
        let currentPage = 1;
        let rowsPerPage = 20;

        function init() {
            if(!searchInput) return;
            const savedState = sessionStorage.getItem('productFilters');
            if (savedState) {
                const state = JSON.parse(savedState);
                searchInput.value = state.search || '';
                categoryFilter.value = state.cat || 'all';
                statusFilter.value = state.status || 'all';
                rowsPerPageSelect.value = state.rows || '20';
                rowsPerPage = parseInt(state.rows);
            }
            applyFilters();
            if (savedState) {
                const state = JSON.parse(savedState);
                if (state.page) {
                    currentPage = parseInt(state.page);
                    renderTable();
                }
            }
        }

        function saveState() {
            const state = {
                search: searchInput.value,
                cat: categoryFilter.value,
                status: statusFilter.value,
                rows: rowsPerPageSelect.value,
                page: currentPage
            };
            sessionStorage.setItem('productFilters', JSON.stringify(state));
        }

        function applyFilters() {
            const searchText = searchInput.value.toLowerCase();
            const selCat = categoryFilter.value; 
            const selStatus = statusFilter.value; 

            filteredRows = allRows.filter(row => {
                const name = row.getAttribute('data-name');
                const catId = row.getAttribute('data-cat-id');
                const parentId = row.getAttribute('data-parent-id');
                const isFeatured = row.getAttribute('data-featured');

                const matchesSearch = name.includes(searchText);

                let matchesCat = true;
                if(selCat !== 'all') {
                    if (catId !== selCat && parentId !== selCat) {
                        matchesCat = false;
                    }
                }

                let matchesStatus = true;
                if(selStatus === 'featured' && isFeatured !== "1") matchesStatus = false;
                if(selStatus === 'standard' && isFeatured !== "0") matchesStatus = false;

                return matchesSearch && matchesCat && matchesStatus;
            });

            currentPage = 1;
            saveState();
            renderTable();
        }

        function renderTable() {
            allRows.forEach(row => row.style.display = 'none');
            const noResults = document.getElementById('noResults');
            if (filteredRows.length === 0) {
                noResults.style.display = 'block';
                document.getElementById('totalItems').innerText = 0;
                document.getElementById('showingStart').innerText = 0;
                document.getElementById('showingEnd').innerText = 0;
                document.getElementById('paginationControls').innerHTML = '';
                return;
            } else {
                noResults.style.display = 'none';
            }

            const totalItems = filteredRows.length;
            const totalPages = Math.ceil(totalItems / rowsPerPage);
            
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, totalItems);

            for (let i = startIndex; i < endIndex; i++) {
                filteredRows[i].style.display = '';
            }

            document.getElementById('totalItems').innerText = totalItems;
            document.getElementById('showingStart').innerText = startIndex + 1;
            document.getElementById('showingEnd').innerText = endIndex;

            renderPaginationControls(totalPages);
        }

        function renderPaginationControls(totalPages) {
            const paginationEl = document.getElementById('paginationControls');
            let html = '';
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage - 1})">Geri</a></li>`;
            for (let i = 1; i <= totalPages; i++) {
                html += `<li class="page-item ${currentPage === i ? 'active' : ''}"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
            }
            html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage + 1})">İleri</a></li>`;
            paginationEl.innerHTML = html;
        }

        window.changePage = function(page) {
            currentPage = page;
            saveState();
            renderTable();
        }

        if(searchInput) {
            searchInput.addEventListener('input', applyFilters);
            categoryFilter.addEventListener('change', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
            rowsPerPageSelect.addEventListener('change', function() {
                rowsPerPage = parseInt(this.value);
                applyFilters();
            });
            init();
        }
    });

    function enableBulkEdit() {
        document.getElementById('btnEnableEdit').style.display = 'none';
        document.getElementById('btnSavePrices').style.display = 'inline-block';
        document.getElementById('btnCancelEdit').style.display = 'inline-block';
        document.getElementById('productTable').classList.add('editing');

        const inputs = document.querySelectorAll('.bulk-input');
        inputs.forEach(input => {
            input.disabled = false;
            input.setAttribute('data-original', input.value);
        });
    }
 
    function cancelBulkEdit() {
        location.reload(); 
    }

    function saveBulkUpdates() {
        const rows = document.querySelectorAll('.search-item');
        let data = [];
        let changeCount = 0;

        rows.forEach(row => {
            const id = row.getAttribute('data-id');
            const inputs = row.querySelectorAll('.bulk-input');
            let rowChanged = false;
            let rowData = { id: id };

            inputs.forEach(input => {
                const fieldName = input.getAttribute('data-field');
                const currentVal = input.value;
                const originalVal = input.getAttribute('data-original');
                rowData[fieldName] = currentVal;

                if (originalVal !== null && currentVal !== originalVal) {
                    rowChanged = true;
                }
            });

            if (rowChanged) {
                data.push(rowData);
                changeCount++;
            }
        });

        if (changeCount === 0) {
            alert("Herhangi bir değişiklik yapmadınız.");
            return;
        }

        if(!confirm(changeCount + ' adet ürün güncellenecek. Onaylıyor musunuz?')) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'products.php';

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'bulk_update_products';
        actionInput.value = '1';
        form.appendChild(actionInput);

        const dataInput = document.createElement('input');
        dataInput.type = 'hidden';
        dataInput.name = 'products';
        dataInput.value = JSON.stringify(data);
        form.appendChild(dataInput);

        document.body.appendChild(form);
        form.submit();
    }
</script>
</body>
</html>