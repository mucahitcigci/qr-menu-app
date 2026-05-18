<?php
// Footer için Kategorileri Çek (Limit 10, En Eskiler Başta)
$footerCats = $db->query("SELECT * FROM categories WHERE parent_id = 0 AND is_deleted = 0 ORDER BY id ASC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<footer class="footer-custom" id="footer">
    <div class="container">
        <div class="row gy-5">
            
            <div class="col-lg-5 col-md-12">
                <div class="footer-logo-box">
                    <?php if(!empty($settings['logo'])): ?>
                        <img src="uploads/<?php echo $settings['logo']; ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    <?php else: ?>
                        <h4 class="text-dark m-0">LOGO</h4>
                    <?php endif; ?>
                </div>
                
                <p class="mb-4 text-white-50" style="max-width: 350px;">
                    <?php echo htmlspecialchars($settings['footer_text'] ?? 'Damak tadınızın en tatlı adresi QR Menu, yılların tecrübesiyle hizmetinizde.'); ?>
                </p>

                <div class="footer-contact-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><?php echo nl2br(htmlspecialchars($settings['address'])); ?></span>
                </div>
                <div class="footer-contact-item">
                    <i class="fa-solid fa-phone"></i>
                    <span><?php echo htmlspecialchars($settings['phone']); ?></span>
                </div>
                <!-- <div class="footer-contact-item">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span><?php // echo htmlspecialchars($settings['whatsapp']); ?></span>
                </div> -->

                <div class="mt-4">
                    <?php if($settings['instagram']): ?>
                        <a href="<?php echo $settings['instagram']; ?>" class="text-white me-3 fs-5 hover-gold"><i class="fa-brands fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if($settings['whatsapp']): ?>
                        <a href="https://wa.me/<?php echo str_replace(' ','',$settings['whatsapp']); ?>" class="text-white fs-5 hover-gold"><i class="fa-brands fa-whatsapp"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h4 class="footer-heading">Hızlı Erişim</h4>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fa-solid fa-chevron-right"></i> Anasayfa</a></li>
                    <li><a href="index.php#why-us"><i class="fa-solid fa-chevron-right"></i> Hakkımızda</a></li>
                    <li><a href="index.php#flavors"><i class="fa-solid fa-chevron-right"></i> Lezzetlerimiz</a></li>
                    <li><a href="contact.php"><i class="fa-solid fa-chevron-right"></i> İletişim</a></li>
                      <li><a href="gallery.php"><i class="fa-solid fa-chevron-right"></i> Galeri</a></li>
                   
                    <?php if($settings['qr_menu_active']): ?>
                        <li><a href="qr/"><i class="fa-solid fa-chevron-right"></i> QR Menü</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h4 class="footer-heading">Ürünlerimiz</h4>
                <ul class="footer-links row">
                    <?php foreach($footerCats as $cat): ?>
                        <li class="col-6"> <a href="qr/menu.php?cat_id=<?php echo $cat['id']; ?>">
                                <i class="fa-solid fa-chevron-right"></i> <?php echo $cat['name']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>
    </div>

    <div class="copyright-area">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">
                &copy; <?php echo date("Y"); ?> <strong class="text-white"><?php echo htmlspecialchars($settings['site_title']); ?></strong>. Tüm hakları saklıdır.
            </div>
            <div>
                Tasarım & Yazılım: <a href="https://www.artchille.com/" class="text-decoration-none text-warning">Artchille Digital</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Header Scroll Efekti (Burada tutuyoruz ki her sayfada çalışsın)
    window.addEventListener("scroll", function() {
        var header = document.getElementById("mainHeader");
        if (header) {
            if (window.scrollY > 50) {
                header.classList.add("scrolled");
            } else {
                header.classList.remove("scrolled");
            }
        }
    });

    // Mobil Menü Fonksiyonları
    function toggleMenu() { document.getElementById('mainNav')?.classList.toggle('active'); }
    function closeMenu() { document.getElementById('mainNav')?.classList.remove('active'); }
    function openMobileMenu() { document.getElementById("mobileMenu")?.classList.add("active"); document.body.style.overflow = "hidden"; }
    function closeMobileMenu() { document.getElementById("mobileMenu")?.classList.remove("active"); document.body.style.overflow = "auto"; }
</script>