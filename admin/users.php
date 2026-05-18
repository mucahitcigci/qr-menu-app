<?php
session_start();
require_once '../core/db.php';

// YETKİ KONTROLÜ: Sadece 'admin' olanlar girebilir
// Eğer rol 'admin' DEĞİLSE (yani editorsa veya tanımsızsa) durdur.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
   die("<div style='text-align:center; margin-top:50px;'><h3>⛔ Yetkisiz Erişim</h3><p>Düzenleyiciler ayarlar sayfasına erişemez.</p><a href='index.php'>Geri Dön</a></div>");
}
// --- KULLANICI SİLME ---
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    // Kendini silemesin
    if ($del_id != $_SESSION['admin_id']) {
        $db->prepare("DELETE FROM admins WHERE id = ?")->execute([$del_id]);
    }
    header("Location: users.php?status=deleted"); exit;
}

// --- YENİ KULLANICI EKLEME ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username   = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    // Şifreyi güvenli hashle
    $password   = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $role       = $_POST['role'];

    $check = $db->prepare("SELECT count(*) FROM admins WHERE username = ?");
    $check->execute([$username]);
    
    if ($check->fetchColumn() > 0) {
        $error = "Bu kullanıcı adı zaten kullanılıyor.";
    } else {
        $stmt = $db->prepare("INSERT INTO admins (username, first_name, last_name, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $first_name, $last_name, $password, $role]);
        header("Location: users.php?status=added"); exit;
    }
}

$admins = $db->query("SELECT * FROM admins ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php include 'inc/sidebar.php'; ?>
    
    <div id="page-content-wrapper">
           <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid px-4">
            
            <div class="card mb-4 mt-4 shadow-sm">
                <div class="card-header bg-white fw-bold">
                    <i class="fa-solid fa-user-plus me-1"></i> Yeni Kullanıcı Ekle
                </div>
                <div class="card-body">
                    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    
                    <form method="POST" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label>Ad</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Soyad</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Kullanıcı Adı</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Şifre</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="col-md-9">
                            <label>Yetki</label>
                            <select name="role" class="form-select">
                                <option value="editor">Düzenleyici (Sadece Ürün Yönetimi)</option>
                                <option value="admin">Yönetici (Tam Yetki)</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" name="add_user" class="btn btn-primary w-100">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ad Soyad</th>
                                <th>Kullanıcı Adı</th>
                                <th>Yetki</th>
                                <th class="text-end">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($admins as $admin): ?>
                            <tr>
                                <td>#<?php echo $admin['id']; ?></td>
                                <td><?php echo htmlspecialchars(($admin['first_name'] ?? '') . ' ' . ($admin['last_name'] ?? '')); ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($admin['username']); ?></td>
                                <td>
                                    <?php 
                                        // Basitleştirilmiş Etiketler
                                        if($admin['role'] == 'admin') 
                                            echo '<span class="badge bg-primary">Yönetici</span>';
                                        else 
                                            echo '<span class="badge bg-secondary">Düzenleyici</span>';
                                    ?>
                                </td>
                                <td class="text-end">
                                    <?php if($admin['id'] != $_SESSION['admin_id']): ?>
                                        <a href="users.php?delete_id=<?php echo $admin['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istediğine emin misin?');">
                                            <i class="fa-solid fa-trash"></i> Sil
                                        </a>
                                    <?php else: ?>
                                        <small class="text-muted">(Siz)</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>