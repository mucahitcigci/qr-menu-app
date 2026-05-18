<h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">İletişim Bilgileri</h6>
<div class="alert alert-light border small">
    <i class="fa-solid fa-info-circle text-primary"></i> Bu bilgiler İletişim sayfasında ve Footer'da görünür.
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label"><i class="fa-brands fa-whatsapp text-success"></i> WhatsApp Numarası</label>
        <input type="text" name="whatsapp" class="form-control" placeholder="905xxxxxxxxx" value="<?php echo htmlspecialchars($settings['whatsapp'] ?? ''); ?>">
        <div class="form-text">Başında 0 veya + olmadan (Örn: 905321234567).</div>
    </div>
    <div class="col-md-6">
        <label class="form-label"><i class="fa-solid fa-phone"></i> Telefon Numarası</label>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label"><i class="fa-solid fa-envelope text-warning"></i> İletişim E-Postası</label>
        <input type="text" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
        <div class="form-text">Sitede ziyaretçilere görünecek mail adresi.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label"><i class="fa-brands fa-instagram text-danger"></i> Instagram Linki</label>
        <input type="text" name="instagram" class="form-control" value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>">
    </div>

    <div class="col-md-12">
        <label class="form-label"><i class="fa-solid fa-clock"></i> Çalışma Saatleri</label>
        <input type="text" name="work_hours" class="form-control" placeholder="Örn: Pazartesi - Pazar: 09:00 - 24:00" value="<?php echo htmlspecialchars($settings['work_hours'] ?? ''); ?>">
    </div>

    <div class="col-md-12">
        <label class="form-label"><i class="fa-solid fa-location-dot"></i> Açık Adres</label>
        <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
    </div>
</div>