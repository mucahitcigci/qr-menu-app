<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_title'] ?? 'QR Menu'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['seo_desc'] ?? ''); ?>">
    
    <?php if(!empty($settings['favicon'])): ?>
        <link rel="icon" href="uploads/<?php echo $settings['favicon']; ?>" type="image/x-icon">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="assets/css/fonts.css">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/theme.css.php">

       
</head>