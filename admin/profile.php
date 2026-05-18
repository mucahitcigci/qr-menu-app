<?php
session_start();
require_once '../core/db.php';

// Giriş kontrolü
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$current_id = $_SESSION['admin_id'];
$success = "";
$error = "";

// --- FORMU KAYDETME İŞLEMİ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $password   = trim($_POST['password']);

    // 1. Kullanıcı adı kontrolü
    $check = $db->prepare("SELECT count(*) FROM admins WHERE username = ? AND id != ?");
    $check->execute([$username, $current_id]);

    if ($check->fetchColumn() > 0) {
        $error = "Bu kullanıcı adı zaten başkası tarafından kullanılıyor.";
    } else {
        // 2. Güncelleme Sorgusunu Hazırla
        if (!empty($password)) {
            $new_pass = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE admins SET username=?, first_name=?, last_name=?, password=? WHERE id=?";
            $params = [$username, $first_name, $last_name, $new_pass, $current_id];
        } else {
            $sql = "UPDATE admins SET username=?, first_name=?, last_name=? WHERE id=?";
            $params = [$username, $first_name, $last_name, $current_id];
        }

        $stmt = $db->prepare($sql);
       if ($stmt->execute($params)) {
            $success = "Profil bilgileriniz başarıyla güncellendi.";
            
            // 1. Session'ı PHP tarafında güncelle (Bir sonraki giriş için)
            $fullName = $first_name . ' ' . $last_name;
            $_SESSION['admin_name'] = $fullName;
            
            // 2. JAVASCRIPT İLE ANINDA GÖRÜNTÜYÜ GÜNCELLE
            // Bu kod tarayıcıdaki ismi sayfa yenilenmeden değiştirir.
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    var adminNameElement = document.getElementById('headerAdminName');
                    if(adminNameElement) {
                        adminNameElement.innerText = '" . $fullName . "';
                    }
                });
            </script>";

        } else {
            $error = "Bir hata oluştu.";
        }
    }
}

// --- MEVCUT BİLGİLERİ ÇEK ---
$q = $db->prepare("SELECT * FROM admins WHERE id = ?");
$q->execute([$current_id]);
$user = $q->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilim - Yönetim Paneli</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php include 'inc/sidebar.php'; ?>
    
    <div id="page-content-wrapper">
        
        <?php require_once 'inc/nav.php'; ?>
        </nav>

        <div class="container-fluid px-4">
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card mb-4 mt-4 shadow-sm">
                        <div class="card-header bg-white fw-bold">
                            Hesap Bilgilerim
                        </div>
                        <div class="card-body">
                            
                            <?php if($success): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <?php echo $success; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Ad</label>
                                        <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Soyad</label>
                                        <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kullanıcı Adı (Giriş için)</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                </div>

                                <hr class="my-4">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Yeni Şifre</label>
                                    <input type="password" name="password" class="form-control" placeholder="Değiştirmek istemiyorsanız boş bırakın">
                                    <div class="form-text text-muted">Şifrenizi değiştirmek istemiyorsanız bu alanı boş bırakın.</div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-solid fa-save me-2"></i> Güncelle
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>