<?php
session_start();
require_once '../core/db.php';

// Güvenlik
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$view = isset($_GET['view']) && $_GET['view'] == 'trash' ? 'trash' : 'active';

// --- İŞLEMLER ---

// 1. Çöpe At
if (isset($_GET['soft_delete_id'])) {
    $id = (int)$_GET['soft_delete_id'];
    $check = $db->prepare("SELECT count(*) FROM categories WHERE parent_id = ? AND is_deleted = 0");
    $check->execute([$id]);
    
    if ($check->fetchColumn() > 0) {
        header("Location: categories.php?status=error_parent");
        exit;
    }
    
    $db->prepare("UPDATE categories SET is_deleted = 1 WHERE id = ?")->execute([$id]);
    header("Location: categories.php?status=trashed"); 
    exit;
}

// 2. Geri Yükle
if (isset($_GET['restore_id'])) {
    $id = (int)$_GET['restore_id'];
    $db->prepare("UPDATE categories SET is_deleted = 0 WHERE id = ?")->execute([$id]);
    header("Location: categories.php?view=trash&status=restored"); 
    exit;
}

// 3. Kalıcı Sil
if (isset($_GET['permanent_delete_id'])) {
    $id = (int)$_GET['permanent_delete_id'];
    $q = $db->prepare("SELECT image FROM categories WHERE id = ?"); $q->execute([$id]); $img = $q->fetchColumn();
    if ($img && file_exists("../uploads/$img")) unlink("../uploads/$img");
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    header("Location: categories.php?view=trash&status=deleted_permanently"); 
    exit;
}

// 4. Ekle (GÜNCELLENDİ: created_by eklendi)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDir = '../uploads/'; 
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) $imagePath = $fileName;
    }

    // SQL Sorgusu: created_by eklendi
    $sql = "INSERT INTO categories (parent_id, name, description, image, rank, is_deleted, created_by) VALUES (?, ?, ?, ?, ?, 0, ?)";
    
    $db->prepare($sql)->execute([
        (int)$_POST['parent_id'], 
        trim($_POST['name']), 
        trim($_POST['description']), 
        $imagePath, 
        (int)$_POST['rank'],
        $_SESSION['admin_id'] // <-- EKLENEN KISIM
    ]);
    
    header("Location: categories.php?status=added"); exit;
}

// 5. Güncelle (GÜNCELLENDİ: updated_by eklendi)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_category'])) {
    $id = (int)$_POST['cat_id'];
    
    // Eski resmi bul
    $q = $db->prepare("SELECT image FROM categories WHERE id = ?"); 
    $q->execute([$id]); 
    $oldImage = $q->fetchColumn(); 
    $imagePath = $oldImage;

    // Yeni resim yüklendiyse
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDir = '../uploads/'; 
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = $fileName; 
            if ($oldImage && file_exists("../uploads/$oldImage")) unlink("../uploads/$oldImage");
        }
    }

    // SQL Sorgusu: updated_by eklendi
    $sql = "UPDATE categories SET parent_id=?, name=?, description=?, image=?, rank=?, updated_by=? WHERE id=?";
    
    $db->prepare($sql)->execute([
        (int)$_POST['parent_id'], 
        trim($_POST['name']), 
        trim($_POST['description']), 
        $imagePath, 
        (int)$_POST['rank'],
        $_SESSION['admin_id'], // <-- EKLENEN KISIM (updated_by)
        $id
    ]);
    
    header("Location: categories.php?status=updated"); exit;
}
// Listeleme Sorgusu (YENİ HALİ)
// Kategorileri çekerken, ekleyen ve güncelleyen admin isimlerini de alıyoruz.
$sql = "SELECT c.*, 
               creator.username as creator_name,
               editor.username as editor_name
        FROM categories c
        LEFT JOIN admins creator ON c.created_by = creator.id
        LEFT JOIN admins editor ON c.updated_by = editor.id
        WHERE c.is_deleted = 0 
        ORDER BY c.parent_id ASC, c.rank ASC";

$categories = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$allCategories = $db->query("SELECT * FROM categories WHERE is_deleted = 0 ORDER BY rank ASC")->fetchAll(PDO::FETCH_ASSOC);
function getCategoryTree($categories, $parentId = 0, $indent = '') {
    $html = '';
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parentId) {
            $html .= '<option value="'.$cat['id'].'">'.$indent.' '.$cat['name'].'</option>';
            $html .= getCategoryTree($categories, $cat['id'], $indent . '-- ');
        }
    } return $html;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategoriler - QR Menu</title>
       <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php require_once 'inc/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light d-flex flex-column min-vh-100">
            <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h2 class="mb-2 mb-md-0"><?php echo ($view == 'trash') ? '🗑️ Çöp Kutusu' : '📂 Kategori Yönetimi'; ?></h2>
                <div>
                    <?php if($view == 'active'): ?>
                        <a href="categories.php?view=trash" class="btn btn-secondary btn-sm mb-2 mb-md-0">
                            <i class="fa-solid fa-trash"></i> Çöp (<span id="trashCount"><?php echo $db->query("SELECT count(*) FROM categories WHERE is_deleted=1")->fetchColumn(); ?></span>)
                        </a>
                        <button class="btn btn-primary btn-sm mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fa-solid fa-plus"></i> Yeni Ekle
                        </button>
                    <?php else: ?>
                        <a href="categories.php" class="btn btn-outline-secondary btn-sm">⬅️ Geri Dön</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($view == 'active'): ?>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-search text-muted"></i></span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Kategori ara...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select id="filterType" class="form-select">
                                <option value="all">Tüm Kategoriler</option>
                                <option value="main">Ana Kategoriler</option>
                                <option value="sub">Alt Kategoriler</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                             <select id="rowsPerPage" class="form-select">
                                <option value="20">20 Göster</option>
                                <option value="50">50 Göster</option>
                                <option value="100">100 Göster</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'error_parent'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> HATA: Alt kategorisi olan bir ana kategoriyi silemezsiniz!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'trashed'): ?>
                    <div class="alert alert-warning alert-dismissible fade show">
                        <i class="fa-solid fa-trash me-2"></i> Kategori çöp kutusuna taşındı.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'added'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fa-solid fa-check me-2"></i> Kategori başarıyla eklendi.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'updated'): ?>
                    <div class="alert alert-primary alert-dismissible fade show">
                        <i class="fa-solid fa-pen me-2"></i> Kategori güncellendi.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'restored'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fa-solid fa-recycle me-2"></i> Kategori geri yüklendi.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif($_GET['status'] == 'deleted_permanently'): ?>
                    <div class="alert alert-dark alert-dismissible fade show">
                        <i class="fa-solid fa-ban me-2"></i> Kategori kalıcı olarak silindi.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Sıra</th>
                                <th>Resim</th>
                                <th>Adı</th>
                                <th>Türü</th>
                                <th>İşlem Yapan</th>
                                <th class="text-end pe-4">İşlem</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
    <?php
    // 1. Çekilecek Sütunlar (Kategori bilgisi, Üst kategori adı, Ekleyen ve Güncelleyen isimleri)
    $cols = "c.*, 
             p.name as parent_name,
             creator.username as creator_name,
             editor.username as editor_name";

    // 2. Tablo Birleştirmeleri (JOIN)
    // p: Üst kategori ismini çekmek için
    // creator: Ekleyen yönetici ismini çekmek için
    // editor: Güncelleyen yönetici ismini çekmek için
    $joins = "LEFT JOIN categories p ON c.parent_id = p.id
              LEFT JOIN admins creator ON c.created_by = creator.id
              LEFT JOIN admins editor ON c.updated_by = editor.id";

    // 3. Görünüm Moduna Göre Sorgu (Çöp Kutusu mu, Normal Liste mi?)
    if ($view == 'trash') {
        // Silinenleri getir
        $sql = "SELECT $cols FROM categories c $joins WHERE c.is_deleted = 1 ORDER BY c.rank ASC";
    } else {
        // Aktifleri getir
        $sql = "SELECT $cols FROM categories c $joins WHERE c.is_deleted = 0 ORDER BY c.parent_id ASC, c.rank ASC";
    }

    // Sorguyu Çalıştır
    $list = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($list as $cat): 
        $catType = ($cat['parent_id'] == 0) ? 'main' : 'sub';
        $lowerName = mb_strtolower($cat['name'], 'UTF-8');
    ?>
                            <tr class="search-item" data-name="<?php echo $lowerName; ?>" data-type="<?php echo $catType; ?>">
                                <td class="ps-4"><?php echo $cat['rank']; ?></td>
                                <td><?php if($cat['image']) echo '<img src="../uploads/'.$cat['image'].'" width="40" height="40" class="rounded object-fit-cover">'; ?></td>
                                <td class="fw-bold"><?php echo ($cat['parent_id'] != 0 ? '<span class="text-muted ms-2">↳</span> ' : '') . $cat['name']; ?></td>
                                <td><span class="badge <?php echo $cat['parent_id']==0?'bg-primary bg-opacity-10 text-primary':'bg-secondary bg-opacity-10 text-secondary'; ?>"><?php echo $cat['parent_id']==0?'Ana':'Alt'; ?></span></td>
                               <td>
    <div style="font-size: 0.75rem; line-height: 1.3;">
        
        <?php if(!empty($cat['creator_name'])): ?>
            <div class="text-muted">
                <i class="fa-solid fa-plus-circle text-primary" style="font-size: 0.6rem;"></i> 
                Ekleyen: <strong class="text-dark"><?php echo htmlspecialchars($cat['creator_name']); ?></strong>
            </div>
        <?php else: ?>
            <span class="text-muted small">-</span>
        <?php endif; ?>

        <?php if(!empty($cat['editor_name'])): ?>
            <div class="text-muted mt-1">
                <i class="fa-solid fa-pen text-warning" style="font-size: 0.6rem;"></i> 
                Güncel.: <strong class="text-dark"><?php echo htmlspecialchars($cat['editor_name']); ?></strong>
            </div>
        <?php endif; ?>

    </div>
</td>
                                <td class="text-end pe-4">
                                    <?php if($view == 'active'): ?>
                                        <button class="btn btn-sm btn-outline-warning border-0 edit-btn" data-id="<?php echo $cat['id']; ?>" data-name="<?php echo $cat['name']; ?>" data-parent="<?php echo $cat['parent_id']; ?>" data-rank="<?php echo $cat['rank']; ?>" data-desc="<?php echo $cat['description']; ?>" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-solid fa-pen"></i></button>
                                        <a href="categories.php?soft_delete_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Çöp kutusuna taşınsın mı?');"><i class="fa-solid fa-trash"></i></a>
                                    <?php else: ?>
                                        <a href="categories.php?restore_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-recycle"></i></a>
                                        <a href="categories.php?permanent_delete_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-dark" onclick="return confirm('Kalıcı sil!');"><i class="fa-solid fa-ban"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div id="noResults" class="text-center py-5 text-muted" style="display:none;"><p>Sonuç bulunamadı.</p></div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                    <div class="text-muted small">
                        Toplam <span id="totalItems">0</span> kayıttan <span id="showingStart">0</span> - <span id="showingEnd">0</span> arası gösteriliyor.
                    </div>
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
                <div class="modal-header"><h5 class="modal-title">Yeni Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Üst Kategori</label><select name="parent_id" class="form-select"><option value="0">--- Ana Kategori ---</option><?php echo getCategoryTree($allCategories); ?></select></div>
                    <div class="mb-3"><label>Ad</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>Sıralama</label><input type="number" name="rank" class="form-control" value="0"></div>
                    <div class="mb-3"><label>Açıklama</label><textarea name="description" class="form-control"></textarea></div>
                    <div class="mb-3"><label>Resim</label><input type="file" name="image" class="form-control"></div>
                    <input type="hidden" name="add_category" value="1">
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
                <div class="modal-header"><h5 class="modal-title">Düzenle</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="cat_id" id="edit_cat_id">
                    <div class="mb-3"><label>Üst Kategori</label><select name="parent_id" id="edit_parent_id" class="form-select"><option value="0">--- Ana Kategori ---</option><?php echo getCategoryTree($allCategories); ?></select></div>
                    <div class="mb-3"><label>Ad</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                    <div class="mb-3"><label>Sıralama</label><input type="number" name="rank" id="edit_rank" class="form-control"></div>
                    <div class="mb-3"><label>Açıklama</label><textarea name="description" id="edit_desc" class="form-control"></textarea></div>
                    <div class="mb-3"><label>Resim</label><input type="file" name="image" class="form-control"></div>
                    <input type="hidden" name="update_category" value="1">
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
        document.getElementById('edit_cat_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_name').value = btn.getAttribute('data-name');
        document.getElementById('edit_rank').value = btn.getAttribute('data-rank');
        document.getElementById('edit_desc').value = btn.getAttribute('data-desc');
        document.getElementById('edit_parent_id').value = btn.getAttribute('data-parent');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterType = document.getElementById('filterType');
        const rowsPerPageSelect = document.getElementById('rowsPerPage');
        const allRows = Array.from(document.querySelectorAll('.search-item'));
        
        let filteredRows = [];
        let currentPage = 1;
        let rowsPerPage = 20;

        function init() {
            if(!searchInput) return;

            // 1. Ayarları Geri Yükle
            const savedState = sessionStorage.getItem('categoryFilters');
            if (savedState) {
                const state = JSON.parse(savedState);
                searchInput.value = state.search || '';
                filterType.value = state.filter || 'all';
                rowsPerPageSelect.value = state.rows || '20';
                rowsPerPage = parseInt(state.rows);
            }

            // 2. Filtrele
            applyFilters();

            // 3. Sayfayı Geri Yükle
            if (savedState) {
                const state = JSON.parse(savedState);
                if (state.page) {
                    currentPage = parseInt(state.page);
                    renderTable();
                }
            }
        }

        // State Kaydetme
        function saveState() {
            const state = {
                search: searchInput.value,
                filter: filterType.value,
                rows: rowsPerPageSelect.value,
                page: currentPage
            };
            sessionStorage.setItem('categoryFilters', JSON.stringify(state));
        }

        function applyFilters() {
            const searchText = searchInput.value.toLowerCase();
            const filterValue = filterType.value;
            
            filteredRows = allRows.filter(row => {
                const name = row.getAttribute('data-name');
                const type = row.getAttribute('data-type');
                
                const matchesSearch = name.includes(searchText);
                
                let matchesFilter = true;
                if (filterValue === 'main' && type !== 'main') matchesFilter = false;
                if (filterValue === 'sub' && type !== 'sub') matchesFilter = false;
                
                return matchesSearch && matchesFilter;
            });
            
            currentPage = 1;
            saveState(); // Kaydet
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
            let html = `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage - 1})">Geri</a></li>`;
            for (let i = 1; i <= totalPages; i++) {
                html += `<li class="page-item ${currentPage === i ? 'active' : ''}"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
            }
            html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage + 1})">İleri</a></li>`;
            paginationEl.innerHTML = html;
        }

        window.changePage = function(page) {
            currentPage = page;
            saveState(); // Kaydet
            renderTable();
        }

        if(searchInput) {
            searchInput.addEventListener('input', applyFilters);
            filterType.addEventListener('change', applyFilters);
            rowsPerPageSelect.addEventListener('change', function() { rowsPerPage = parseInt(this.value); applyFilters(); });
            init();
        }
    });
</script>
</body>
</html>