<?php
session_start();
require_once '../core/db.php';

// Güvenlik: Giriş yapmamışsa at
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex" id="wrapper">
      <?php require_once 'inc/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light">
        
              <?php require_once 'inc/nav.php'; ?>

        <div class="container-fluid p-4">
            <h2 class="mb-4">Özet Durum</h2>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-muted">Toplam Kategori</h5>
                            <p class="card-text display-6 fw-bold">
                                <?php echo $db->query("SELECT count(*) FROM categories")->fetchColumn(); ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-muted">Toplam Ürün</h5>
                            <p class="card-text display-6 fw-bold">
                                <?php echo $db->query("SELECT count(*) FROM products")->fetchColumn(); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-muted">Okunan Bloglar</h5>
                            <p class="card-text display-6 fw-bold">
                                <?php echo $db->query("SELECT count(*) FROM blogs")->fetchColumn(); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-4">
                Sol menüden işlem yapmak istediğiniz alanı seçiniz.
            </div>

        </div>
        <?php require_once 'inc/footer.php'; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>