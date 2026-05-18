<?php
// Slider resimlerini çek
$sliders = $db->query("SELECT * FROM slider_images ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$count = count($sliders);
?>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-light border-0">
            <div class="card-body text-center">
                <h6 class="fw-bold mb-3">Yeni Slider Ekle</h6>
                
                <?php if($count >= 5): ?>
                    <div class="alert alert-warning small">
                        <i class="fa-solid fa-triangle-exclamation"></i> Maksimum 5 resim sınırına ulaştınız. Yeni eklemek için önce birini silin.
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <i class="fa-solid fa-cloud-arrow-up fa-3x text-secondary mb-3"></i>
                        <input type="file" name="slider_image" class="form-control" accept="image/*">
                        <div class="form-text small">Önerilen Boyut: 1920x700px</div>
                    </div>
                    <div class="alert alert-info small text-start">
                        <ul class="mb-0 ps-3">
                            <li>Sadece bir resim seçin.</li>
                            <li>Ayarları kaydet'e basınca yüklenir.</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">Yüklü Görseller (<?php echo $count; ?>/5)</h6>
        
        <?php if($count == 0): ?>
            <p class="text-muted text-center py-4">Henüz slider görseli yüklenmemiş.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Görsel</th>
                            <th class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($sliders as $slide): ?>
                        <tr>
                            <td class="text-center" style="width: 150px;">
                                <img src="../uploads/<?php echo $slide['image_path']; ?>" class="rounded" style="height: 60px; object-fit: cover;">
                            </td>
                            <td class="text-end">
                                <a href="settings.php?delete_slider_id=<?php echo $slide['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bu görseli silmek istediğine emin misin?');">
                                    <i class="fa-solid fa-trash"></i> Sil
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>