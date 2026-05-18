<?php
$sliderImages = $db->query("SELECT * FROM slider_images ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="main-slider position-relative" id="home" style="height: 60vh; overflow: hidden; background: #333;">
    <?php if(count($sliderImages) > 0): ?>
        <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="2500" data-bs-pause="false"> 
            <div class="carousel-indicators" style="bottom: 30px;">
                <?php foreach($sliderImages as $key => $slide): ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $key; ?>" class="<?php echo $key==0?'active':''; ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner h-100">
                <?php foreach($sliderImages as $key => $slide): ?>
                <div class="carousel-item h-100 <?php echo $key==0?'active':''; ?>">
                    <img src="uploads/<?php echo $slide['image_path']; ?>" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6);" alt="Slider">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100" style="top:0; bottom:0;">
                        <h1 class="slider-text animate__animated animate__fadeInDown text-white fw-bold mb-3"><?php echo $settings['site_title']; ?></h1>
                        <p class="text-white fs-4 fw-light text-uppercase animate__animated animate__fadeInUp" style="letter-spacing: 5px;"><?php echo $settings['slogan']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div style="position:absolute; width:100%; height:100%; background: url('<?php echo !empty($settings['cover_image']) ? "uploads/".$settings['cover_image'] : "https://via.placeholder.com/1920x1080"; ?>') center/cover; filter: brightness(0.6);"></div>
        <div class="container position-relative z-1 text-center text-white h-100 d-flex flex-column justify-content-center align-items-center">
            <h1 class="slider-text text-white fw-bold mb-3"><?php echo $settings['site_title']; ?></h1>
            <h3 class="text-uppercase opacity-75" style="letter-spacing: 5px;"><?php echo $settings['slogan']; ?></h3>
        </div>
    <?php endif; ?>
</section>