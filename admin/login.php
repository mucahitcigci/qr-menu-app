<?php
session_start();
require_once '../core/db.php';

// Zaten giriş yapmışsa yönlendir
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!$username || !$password) {
        $error = "Lütfen tüm alanları doldurun.";
    } else {
        // Kullanıcıyı veritabanından çek
        $q = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $q->execute([$username]);
        $user = $q->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $loginSuccess = false;

            // 1. YÖNTEM: Şifreli (Hash) Kontrolü (Yeni Kullanıcılar İçin)
            if (password_verify($password, $user['password'])) {
                $loginSuccess = true;
            } 
            // 2. YÖNTEM: Düz Metin Kontrolü (Eski Kullanıcılar İçin - GÜVENLİK AĞI)
            elseif ($password == $user['password']) {
                $loginSuccess = true;
            }

            if ($loginSuccess) {
                // SESSION ATAMALARI
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['username']; 
                 $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name']; 
                

                $_SESSION['role'] = isset($user['role']) ? $user['role'] : 'super_admin'; 

                header("Location: index.php");
                exit;
            } else {
                $error = "Şifre hatalı!";
            }
        } else {
            $error = "Kullanıcı bulunamadı!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi - QR Menu</title>    
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; border: none; shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .card-header { background: #6c5ce7; color: white; text-align: center; padding: 20px; font-weight: bold; }
        .btn-custom { background: #6c5ce7; color: white; }
        .btn-custom:hover { background: #5b4bc4; color: white; }
    </style>
</head>
<body>

<div class="card login-card shadow-lg">
    <div class="card-header h4">
        QR Menu Panel
    </div>
    <div class="card-body p-4">
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-custom w-100 py-2">Giriş Yap</button>
        </form>
    </div>
    <div class="card-footer text-center text-muted small">
        &copy; 2025 QR Menü Yönetimi
    </div>
</div>

</body>
</html>