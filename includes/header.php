<header class="navbar-custom" id="mainHeader">
    <div class="container h-100 d-flex justify-content-between align-items-center">
        
        <a href="index.php" class="text-decoration-none d-flex align-items-center">
            <div class="nav-logo-wrapper me-3">
                <?php if(!empty($settings['logo'])): ?>
                    <img src="uploads/<?php echo $settings['logo']; ?>" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                <?php else: ?>
                    <i class="fa-solid fa-utensils text-dark"></i>
                <?php endif; ?>
            </div>
          <div class="d-none d-lg-block">
    <span class="d-block text-white fw-bold fs-5" style="line-height:1;"><?php echo $settings['site_title']; ?></span>
    <span class="d-block text-white opacity-60" style="font-size: 0.7rem; letter-spacing: 1px; ">KÜNEFE & TATLI</span>
</div>
        </a>

        <nav class="nav-links-desktop">
            <a href="index.php" class="nav-link-item">Anasayfa</a>
            <a href="#why-us" class="nav-link-item">Kurumsal</a>
            <!-- <a href="#flavors" class="nav-link-item">Lezzetlerimiz</a> -->
                <a href="gallery.php" class="nav-link-item">Galerimiz</a>
            <a href="contact.php" class="nav-link-item">İletişim</a>
            
            <?php if($settings['qr_menu_active']): ?>
                <a href="qr/" class="btn-qr-gold">
                    <i class="fa-solid fa-qrcode me-2"></i> QR Menü
                </a>
            <?php endif; ?>
        </nav>

        <button class="hamburger-btn" onclick="openMobileMenu()">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>

    </div>
</header>

<div class="mobile-menu-overlay" id="mobileMenu">
    <button class="close-menu-btn" onclick="closeMobileMenu()">&times;</button>
    
    <div class="text-center mb-4">
        <?php if(!empty($settings['logo'])): ?>
            <img src="uploads/<?php echo $settings['logo']; ?>" style="width:80px; border-radius:50%; border:2px solid var(--gold);">
        <?php endif; ?>
        <h3 class="text-white mt-3 font-title"><?php echo $settings['site_title']; ?></h3>
    </div>

    <a href="index.php" class="mobile-nav-link" onclick="closeMobileMenu()" style="transition-delay: 0.1s;">Anasayfa</a>
    <a href="#why-us" class="mobile-nav-link" onclick="closeMobileMenu()" style="transition-delay: 0.2s;">Kurumsal</a>
    <a href="#flavors" class="mobile-nav-link" onclick="closeMobileMenu()" style="transition-delay: 0.3s;">Lezzetlerimiz</a>
     <a href="gallery.php" class="mobile-nav-link" onclick="closeMobileMenu()" style="transition-delay: 0.4s;">Galerimiz</a>
    <a href="contact.php" class="mobile-nav-link" onclick="closeMobileMenu()" style="transition-delay: 0.5s;">İletişim</a>
            
    
    <?php if($settings['qr_menu_active']): ?>
        <a href="qr/" class="btn-qr-gold mt-4 mobile-nav-link" style="transition-delay: 0.6s;">QR MENÜYE GİT</a>
    <?php endif; ?>
</div>