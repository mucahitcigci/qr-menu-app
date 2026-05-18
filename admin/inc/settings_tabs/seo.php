<h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">Arama Motoru Optimizasyonu (SEO)</h6>
<div class="mb-3">
    <label class="form-label">Meta Title (Tarayıcı Başlığı)</label>
    <input type="text" name="seo_title" class="form-control" value="<?php echo htmlspecialchars($settings['seo_title'] ?? ''); ?>">
    <div class="form-text">Google arama sonuçlarında çıkan mavi başlık.</div>
</div>
<div class="mb-3">
    <label class="form-label">Meta Description (Açıklama)</label>
    <textarea name="seo_desc" class="form-control" rows="2"><?php echo htmlspecialchars($settings['seo_desc'] ?? ''); ?></textarea>
    <div class="form-text">Google arama sonuçlarında çıkan gri açıklama yazısı.</div>
</div>
<div class="mb-3">
    <label class="form-label">Anahtar Kelimeler</label>
    <input type="text" name="seo_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['seo_keywords'] ?? ''); ?>">
    <div class="form-text">Virgülle ayırarak yazınız (örn: künefe, tatlı, istanbul).</div>
</div>