
<?= view('frontend/inc/headerLink');?>
<body>


  <!-- Header area start here -->
    <div class="top__header top-header-one neo-top-header">
        <div class="container">
            <div class="top__wrapper">
                <a href="<?=base_url();?>" class="main__logo">
                    <img src="<?=base_url('public/assets/template/');?>assets/images/logo.png" alt="logo__image">
                </a>

                <!-- <form action="<?=base_url('products/search');?>" class="search__wrp" method="GET">
                    <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <input type="text" name="search" placeholder="Search for neon signs..." aria-label="Search">
                </form> -->

                <ul class="main-menu">
                        <li>
                            <a href="<?=base_url('collections/customize')?>">Customise Your Neon Light</a>
                        </li>
                        <li>
                            <a href="<?=base_url('collections/category/neon-sign')?>">Neon Sign</a>
                        </li>
                        <li>
                            <a href="<?=base_url('collections/all')?>">Best Seller</a>
                        </li>
                        <li>
                            <a href="<?=base_url('for-business');?>">Business Logo</a>
                        </li>
                    </ul>

                <div class="account__wrap">
                    <a class="cart d-flex align-items-center" aria-label="Search">
                        <span class="cart__icon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                    </a>

                    <?php $accountUrl = (function_exists('isUserLoggedIn') && isUserLoggedIn()) ? base_url('my-account') : base_url('login'); ?>
                    <div class="account d-flex align-items-center">
                        <div class="user__icon">
                            <a href="<?= $accountUrl ?>" aria-label="My Account">
                                <i class="fa-regular fa-user"></i>
                            </a>
                        </div>
                        <!-- <a href="<?= $accountUrl ?>" class="acc__cont">
                            <small class="acc-welcome">Welcome</small>
                            <span class="acc-title">My Account</span>
                        </a> -->
                    </div>

                    <span class="header-v-divider d-none d-md-inline-block" aria-hidden="true"></span>

                    <a href="<?=base_url('cart');?>" class="cart d-flex align-items-center" aria-label="Shopping Cart">
                        <span class="cart__icon">
                            <i class="fa-regular fa-cart-shopping"></i>
                        </span>
                        <span class="badge-count" id="cartCount">0</span>
                        <span class="c__one d-none"><span>Rs</span></span>
                        <span class="one d-none">0.00</span>
                    </a>

                    <!-- Day / Dark Mode Toggle Switch -->
                    <div class="theme-switch-container d-none d-lg-flex align-items-center">
                        <button class="theme-toggle-btn js-theme-toggle" type="button" aria-label="Toggle Day and Dark Mode" title="Toggle Day / Dark Mode">
                            <span class="theme-toggle-track">
                                <span class="theme-toggle-thumb">
                                    <i class="fa-solid fa-moon icon-dark"></i>
                                    <i class="fa-solid fa-sun icon-light"></i>
                                </span>
                            </span>
                            <span class="theme-mode-text d-none d-xl-inline-block">Dark</span>
                        </button>
                    </div>

                       <div class="d-flex align-items-center gap-3 justify-content-between w-100 d-lg-none">
                        <div class="header-bar-wrap d-flex align-items-center gap-2">
                            <div class="header-bar" role="button" tabindex="0" aria-label="Toggle Mobile Navigation">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <span class="menu-btn-label-mobile" onclick="document.querySelector('.header-bar').click()"></span>
                        </div>
                    </div>


                    <div class="flag__wrap d-none">
                        <div class="flag">
                            <img src="<?=base_url('public/assets/template/');?>assets/images/us.png" alt="flag">
                        </div>
                        <select name="flag">
                            <option value="0">Usa</option>
                            <option value="1">Canada</option>
                            <option value="2">Australia</option>
                            <option value="3">Germany</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="header-section neo-nav-header d-none">
        <div class="container">
            <div class="header-wrapper">
                <div class="header-nav-left w-100 d-flex align-items-center">
                    <button id="openButton" type="button" class="side-bar-btn d-none d-lg-inline-flex align-items-center" aria-label="Open Menu">
                        <i class="fa-sharp fa-light fa-bars"></i>
                        <span class="menu-btn-label">MENU</span>
                    </button>

                    <div class="d-flex align-items-center gap-3 justify-content-between w-100 d-lg-none">
                        <div class="header-bar-wrap d-flex align-items-center gap-2">
                            <div class="header-bar" role="button" tabindex="0" aria-label="Toggle Mobile Navigation">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <span class="menu-btn-label-mobile" onclick="document.querySelector('.header-bar').click()">MENU</span>
                        </div>
                        <button class="theme-toggle-btn-compact js-theme-toggle" type="button" aria-label="Toggle Theme" title="Toggle Day / Dark Mode">
                            <i class="fa-solid fa-moon icon-dark"></i>
                            <i class="fa-solid fa-sun icon-light"></i>
                        </button>
                    </div>

                    <ul class="main-menu">
                        <li>
                            <a href="<?=base_url('collections/customize')?>">Customise Your Neon Light</a>
                        </li>
                        <li>
                            <a href="<?=base_url('collections/category/neon-sign')?>">Neon Sign</a>
                        </li>
                        <li>
                            <a href="<?=base_url('collections/all')?>">Best Seller</a>
                        </li>
                        <li>
                            <a href="<?=base_url('for-business');?>">Business Logo</a>
                        </li>
                    </ul>
                </div>

                <div class="shipping__item d-none d-sm-flex align-items-center">
                    <div class="menu__right d-flex align-items-center">
                        <div class="thumb shipping-icon-box">
                            <i class="fa-regular fa-phone"></i>
                        </div>
                        <div class="content">
                            <p>
                                <span><?= getappdata('phone') ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>


    
    <!-- Sidebar area start here -->
    <div id="targetElement" class="side_bar slideInRight side_bar_hidden">
        <div class="side_bar_overlay"></div>
        <div class="logo mb-30">
            <img src="<?=base_url('public/assets/template/')?>assets/images/logo.png" alt="logo">
        </div>
        <!-- Sidebar Theme Switcher -->
        <div class="sidebar-theme-switch mb-30 p-3 rounded d-flex align-items-center justify-content-between">
            <span class="theme-switch-title"><i class="fa-solid fa-circle-half-stroke me-2"></i>Theme Mode</span>
            <button class="theme-toggle-btn js-theme-toggle" type="button" aria-label="Toggle Theme">
                <span class="theme-toggle-track">
                    <span class="theme-toggle-thumb">
                        <i class="fa-solid fa-moon icon-dark"></i>
                        <i class="fa-solid fa-sun icon-light"></i>
                    </span>
                </span>
                <!-- <span class="theme-mode-text">Dark</span> -->
            </button>
        </div>
        <p class="text-justify">All our products are handmade in India with flawless finishing

That enables us to create 100% customized Neon Signs as per your preference. Just reach out to us and we’ll take care of it!</p>
        <ul class="info py-4 mt-65 bor-top bor-bottom">
            <li><i class="fa-solid primary-color fa-location-dot"></i> <a href="#0">info@neonstories.com</a>
            </li>
            <li class="py-4"><i class="fa-solid primary-color fa-phone-volume"></i> <a href="#">+91 2659
                    302 003</a>
            </li>
            <li><i class="fa-solid primary-color fa-paper-plane"></i> <a href="#0">info@neonstories.com</a></li>
        </ul>
        <div class="social-icon mt-65">
            <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#0"><i class="fa-brands fa-twitter"></i></a>
            <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#0"><i class="fa-brands fa-instagram"></i></a>
        </div>
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <!-- Sidebar area end here -->


        <!-- Preloader area start -->
    <div id="preloader" class="neo-preloader" aria-live="polite" aria-label="Loading">
        <div class="neo-preloader-inner">
            <div class="neo-preloader-track">
                <div class="neo-preloader-bar" id="neoPreloaderBar"></div>
            </div>
            <div class="neo-preloader-percent" id="neoPreloaderPercent">0%</div>
        </div>
    </div>
    <div class="loading d-none" aria-hidden="true"></div>
    <script>
        (function () {
            var preloader = document.getElementById('preloader');
            var bar = document.getElementById('neoPreloaderBar');
            var label = document.getElementById('neoPreloaderPercent');
            if (!preloader || !bar || !label) return;

            var current = 0;
            var target = 68;
            var loaded = document.readyState === 'complete';
            var finished = false;

            if (document.readyState === 'interactive') {
                target = 85;
            } else if (loaded) {
                target = 100;
            }

            document.addEventListener('DOMContentLoaded', function () {
                if (!loaded && target < 88) target = 88;
            });

            window.addEventListener('load', function () {
                loaded = true;
                target = 100;
            });

            // Safety fallback in case a third-party asset stalls
            setTimeout(function () {
                loaded = true;
                target = 100;
            }, 4500);

            function tick() {
                if (finished) return;

                var step = loaded ? Math.max(2.2, (target - current) * 0.18) : Math.max(0.35, (target - current) * 0.06);
                current = Math.min(target, current + step);

                var pct = Math.round(current);
                bar.style.width = pct + '%';
                label.textContent = pct + '%';

                if (loaded && pct >= 100) {
                    finished = true;
                    setTimeout(function () {
                        preloader.classList.add('neo-preloader-done');
                    }, 180);
                    return;
                }

                requestAnimationFrame(tick);
            }

            requestAnimationFrame(tick);
        })();
    </script>
    <!-- Preloader area end -->

    <!-- Mouse cursor area start here -->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>
    <!-- Mouse cursor area end here -->
