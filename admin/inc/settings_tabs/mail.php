<h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">SMTP Mail Ayarları</h6>
<div class="alert alert-light border small">
    Sitenizden gönderilen maillerin (şifre sıfırlama, iletişim formu vb.) çalışması için gereklidir.
</div>
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">SMTP Sunucusu (Host)</label>
        <input type="text" name="smtp_host" class="form-control" placeholder="mail.siteadi.com" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Port</label>
        <input type="number" name="smtp_port" class="form-control" value="<?php echo $settings['smtp_port'] ?? 587; ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">E-Posta Adresi</label>
        <input type="text" name="smtp_email" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_email'] ?? ''); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">E-Posta Şifresi</label>
        <input type="password" name="smtp_password" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>">
    </div>
</div>