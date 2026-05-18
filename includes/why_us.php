<section class="py-5" id="why-us">
    <div class="container">
        <h2 class="section-script-title text-center mb-4" style="font-family: 'Great Vibes', cursive; font-size: 3rem; color: var(--primary-color);">Neden Biz</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="gold-card">
                    <div class="fs-1 text-white mb-3" style="width:60px; height:60px; background:#8b7d6b; margin:0 auto; display:flex; align-items:center; justify-content:center; border-radius:10px;"><i class="fa-solid fa-store"></i></div>
                    <h3 class="mb-3" style="font-family:'Great Vibes', cursive; font-size:2rem; color:#6d6052;"><?php echo htmlspecialchars($settings['home_about_title'] ?? 'Hakkımızda'); ?></h3>
                    <p style="font-size:0.9rem; color:#555;"><?php echo nl2br(htmlspecialchars($settings['home_about_text'] ?? '')); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gold-card">
                    <div class="fs-1 text-white mb-3" style="width:60px; height:60px; background:#8b7d6b; margin:0 auto; display:flex; align-items:center; justify-content:center; border-radius:10px;"><i class="fa-solid fa-award"></i></div>
                    <h3 class="mb-3" style="font-family:'Great Vibes', cursive; font-size:2rem; color:#6d6052;"><?php echo htmlspecialchars($settings['home_quality_title'] ?? 'Kalitemiz'); ?></h3>
                    <p style="font-size:0.9rem; color:#555;"><?php echo nl2br(htmlspecialchars($settings['home_quality_text'] ?? '')); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gold-card">
                    <div class="fs-1 text-white mb-3" style="width:60px; height:60px; background:#8b7d6b; margin:0 auto; display:flex; align-items:center; justify-content:center; border-radius:10px;"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="mb-3" style="font-family:'Great Vibes', cursive; font-size:2rem; color:#6d6052;"><?php echo htmlspecialchars($settings['home_branches_title'] ?? 'Şubelerimiz'); ?></h3>
                    <p style="font-size:0.9rem; color:#555;"><?php echo nl2br(htmlspecialchars($settings['home_branches_text'] ?? '')); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>