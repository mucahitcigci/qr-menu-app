<div class="alert alert-info">
    <i class="fa-solid fa-info-circle me-2"></i> Bu bölüm, ana sayfadaki <strong>"Neden Biz"</strong> alanındaki 3 kutucuğu yönetir.
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Kutu 1 (Hakkımızda)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Başlık</label>
                    <input type="text" name="home_about_title" class="form-control" value="<?php echo htmlspecialchars($settings['home_about_title'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="home_about_text" class="form-control" rows="4"><?php echo htmlspecialchars($settings['home_about_text'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Kutu 2 (Kalitemiz)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Başlık</label>
                    <input type="text" name="home_quality_title" class="form-control" value="<?php echo htmlspecialchars($settings['home_quality_title'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="home_quality_text" class="form-control" rows="4"><?php echo htmlspecialchars($settings['home_quality_text'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Kutu 3 (Şubelerimiz)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Başlık</label>
                    <input type="text" name="home_branches_title" class="form-control" value="<?php echo htmlspecialchars($settings['home_branches_title'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="home_branches_text" class="form-control" rows="4"><?php echo htmlspecialchars($settings['home_branches_text'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<h6 class="text-uppercase text-muted border-bottom pb-2 mt-5 mb-3">QR Menü Ayarları</h6>
<div class="row">
    <div class="col-md-4">
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="qr_menu_active" id="qrActive" <?php echo ($settings['qr_menu_active'] ?? 1)?'checked':''; ?> >
            <label class="form-check-label fw-bold" for="qrActive">QR Menü Aktif</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="show_price" id="showPrice" <?php echo ($settings['show_price'] ?? 1)?'checked':''; ?> disabled>
            <label class="form-check-label" for="showPrice">Fiyatları Göster</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="hide_out_of_stock" id="hideStock" <?php echo ($settings['hide_out_of_stock'] ?? 0)?'checked':''; ?> disabled>
            <label class="form-check-label" for="hideStock">Stokta Yokları Gizle</label>
        </div>
    </div>
</div>