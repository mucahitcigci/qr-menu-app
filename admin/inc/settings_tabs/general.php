<div class="row g-4">
    <div class="col-md-7">
        <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">Site Kimliği</h6>
        <div class="mb-3">
            <label class="form-label fw-bold">Site Başlığı</label>
            <input type="text" name="site_title" class="form-control" value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Slogan</label>
            <input type="text" name="slogan" class="form-control" value="<?php echo htmlspecialchars($settings['slogan'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Footer Metni</label>
            <input type="text" name="footer_text" class="form-control" value="<?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?>">
        </div>
        
        <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3 mt-4">Sistem Tercihleri</h6>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tema Rengi</label>
                <input type="color" name="theme_color" class="form-control form-control-color w-100" value="<?php echo $settings['theme_color'] ?>" disabled >
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Para Birimi</label>
                <select name="currency" class="form-select" disabled>
                    <option value="₺" <?php echo ($settings['currency']=='₺')?'selected':''; ?>>₺ (TL)</option>
                    <option value="$" <?php echo ($settings['currency']=='$')?'selected':''; ?>>$ (USD)</option>
                    <option value="€" <?php echo ($settings['currency']=='€')?'selected':''; ?>>€ (EUR)</option>
                </select>
            </div>
        </div>
        
        <div class="form-check form-switch p-3 bg-warning bg-opacity-10 rounded border border-warning mt-2">
            <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance" <?php echo ($settings['maintenance_mode'] ?? 0)?'checked':''; ?>>
            <label class="form-check-label fw-bold text-dark" for="maintenance">🚧 Bakım Modu (Siteyi dışarıya kapat)</label>
        </div>
    </div>

    <div class="col-md-5 border-start">
        <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">Logo & Görseller</h6>
        
        <div class="mb-4 text-center">
            <label class="form-label d-block fw-bold">Ana Logo</label>
            <?php if(!empty($settings['logo'])): ?>
                <img src="../uploads/<?php echo $settings['logo']; ?>" class="img-thumbnail mb-2" style="height: 80px;">
            <?php endif; ?>
            <input type="file" name="logo" class="form-control form-control-sm">
        </div>

       

        <div class="row">
            <div class="col-6 text-center">
                <label class="form-label small fw-bold">QR Logosu</label>
                <?php if(!empty($settings['logo_qr'])): ?>
                    <img src="../uploads/<?php echo $settings['logo_qr']; ?>" class="img-thumbnail mb-2" style="height: 50px;">
                <?php endif; ?>
                <input type="file" name="logo_qr" class="form-control form-control-sm">
            </div>
            <div class="col-6 text-center">
                <label class="form-label small fw-bold">Favicon</label>
                <?php if(!empty($settings['favicon'])): ?>
                    <img src="../uploads/<?php echo $settings['favicon']; ?>" class="img-thumbnail mb-2" style="height: 32px;">
                <?php endif; ?>
                <input type="file" name="favicon" class="form-control form-control-sm">
            </div>
        </div>
    </div>
</div>