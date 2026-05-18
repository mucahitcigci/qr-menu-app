<style>
    /* GENEL LAYOUT AYARLARI */
    #wrapper {
        display: flex;
        width: 100%;
        overflow-x: hidden;
    }

    /* SIDEBAR STİLLERİ */
    #sidebar-wrapper {
        min-height: 100vh;
        width: 250px;
        margin-left: -250px; /* Başlangıçta gizli (Mobil öncelikli) */
        background-color: #fff;
        border-right: 1px solid #dee2e6;
        transition: margin 0.25s ease-out;
        position: fixed; /* Mobilde üstte süzülsün */
        z-index: 1000;
        height: 100%;
        overflow-y: auto;
    }

    #sidebar-wrapper .sidebar-heading {
        padding: 1rem 1.25rem;
        font-size: 1.2rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

  /* İÇERİK ALANI (GÜNCELLENDİ) */
    #page-content-wrapper {
        width: 100%;
        min-width: 100vw;
        transition: margin 0.25s ease-out;
        
        /* Footer'ı alta itmek için gerekli kodlar: */
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* Ekran boyu kadar yer kapla */
    }

    /* DESKTOP GÖRÜNÜMÜ (768px ve üzeri) */
    @media (min-width: 768px) {
        #sidebar-wrapper {
            margin-left: 0; /* Desktopta görünür olsun */
            position: sticky; /* Sayfayla beraber kaymasın */
            top: 0;
            height: 100vh;
        }

        #page-content-wrapper {
            min-width: 0;
            width: 100%;
        }

        /* Desktopta menüyü kapatmak istersek */
        body.sb-sidenav-toggled #sidebar-wrapper {
            margin-left: -250px;
        }
    }

    /* MOBİL GÖRÜNÜMÜ (Butona basınca) */
    body.sb-sidenav-toggled #sidebar-wrapper {
        margin-left: 0; /* Mobilde açılınca görünür yap */
    }

    /* Mobilde menü açılınca içeriği karartma efekti (Overlay) */
    #overlay {
        display: none;
        position: fixed;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        z-index: 998;
        top: 0;
        left: 0;
    }
    body.sb-sidenav-toggled #overlay {
        display: block; /* Sadece menü açıkken göster */
    }
</style>

<div id="overlay" onclick="toggleMenu()"></div>

<div class="border-end bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-light p-3 text-center d-flex justify-content-between align-items-center">
        <div>
            <h5 class="m-0 text-primary fw-bold">QR Menu</h5>
            <small class="text-muted">Yönetim Paneli</small>
        </div>
        <button class="btn btn-sm text-danger d-md-none" onclick="toggleMenu()">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    
    <div class="list-group list-group-flush mt-3">
     <a href="index.php" class="list-group-item list-group-item-action list-group-item-light p-3">
            <i class="fa-solid fa-house me-2"></i> Anasayfa
        </a>

        <a href="categories.php" class="list-group-item list-group-item-action list-group-item-light p-3">
            <i class="fa-solid fa-layer-group me-2"></i> Kategoriler
        </a>
        <a href="products.php" class="list-group-item list-group-item-action list-group-item-light p-3">
            <i class="fa-solid fa-burger me-2"></i> Ürünler 
        </a>
 <a href="gallery.php" class="list-group-item list-group-item-action list-group-item-light p-3">
            <i class="fa-solid fa-images me-2"></i>  Galeri Yönetimi
        </a>
       <?php if($_SESSION['role'] !== 'editor'): ?>
    <a href="settings.php" class="list-group-item list-group-item-action list-group-item-light p-3">
        <i class="fa-solid fa-gear me-2"></i> Ayarlar
    </a>
    <a href="users.php" class="list-group-item list-group-item-action list-group-item-light p-3">
        <i class="fa-solid fa-users-gear me-2"></i> Kullanıcılar
    </a>
<?php endif; ?>

        <a href="logout.php" onclick="sessionStorage.clear()" class="list-group-item list-group-item-action list-group-item-danger p-3 mt-5">
            <i class="fa-solid fa-right-from-bracket me-2"></i> Çıkış Yap
        </a>
    </div>
</div>

<script>
    function toggleMenu() {
        document.body.classList.toggle('sb-sidenav-toggled');
    }
</script>