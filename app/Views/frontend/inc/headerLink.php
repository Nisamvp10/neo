<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('neo_theme');
                var theme = (saved === 'light' || saved === 'dark') ? saved : ((window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', theme);
            } catch(e) {}
        })();
    </script>
    <?php
        $page = $page ?? "";
        if($page == "home"){
                echo '';
        }elseif($page == "Products"){
            echo '';
        }elseif($page == "Contact Us"){
            echo '';
        }elseif($page == "About Us"){
            echo '';
        }elseif($page == "Checkout"){
            echo "";
        }elseif($page == "Cart"){
            echo "";
        }
    ?>

    <!-- End Google Tag Manager -->
    <title><?= esc(!empty($metaTitle) ? $metaTitle . ' | Neon Stories' : 'Neon Stories') ?></title>
    <?php if (!empty($metaDescription)): ?>
    <meta name="description" content="<?= esc($metaDescription) ?>">
    <?php endif; ?>
    <?php if (!empty($metaKeywords)): ?>
    <meta name="keywords" content="<?= esc($metaKeywords) ?>">
    <?php endif; ?>
    <!-- Favicon img -->
    <link rel="shortcut icon" href="<?=base_url('public/assets/template/assets/images/favicon.png');?>">
    <!-- Bootstarp min css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/bootstrap.min.css');?>">
    <!-- All min css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/all.min.css');?>">
    <!-- Swiper bundle min css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/swiper-bundle.min.css');?>">
    <!-- Magnigic popup css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/magnific-popup.css');?>">
    <!-- Animate css -->
    <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/animate.css');?>">
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/slick.css');?>">

    <!-- Nice select css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/nice-select.css');?>">
    <!-- Style css -->
    <link rel="stylesheet" href="<?=base_url('public/assets/template/assets/css/style.css');?>">
    <!-- 2-Font Complementary System (Headings: Stolzl / Plus Jakarta Sans, UI Body: Euclid Circular / Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
