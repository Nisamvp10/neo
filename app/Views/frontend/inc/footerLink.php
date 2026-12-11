<?php
    $faqCurrentPath = trim(strtolower((string) uri_string()), '/');
    $faqSkipPrefixes = [
        'cart',
        'checkout',
        'login',
        'register',
        'forgot-password',
        'otp-verification',
        'reset-password',
        'my-account',
        'faq',
    ];
    $showFooterFaq = true;
    foreach ($faqSkipPrefixes as $prefix) {
        if ($faqCurrentPath === $prefix || strpos($faqCurrentPath, $prefix . '/') === 0) {
            $showFooterFaq = false;
            break;
        }
    }
    if ($showFooterFaq):
?>
 <?= view('frontend/sections/faq_section') ?>
<?php endif; ?>
 <?= view('frontend/inc/footer') ?>
        <!-- JS here -->
       <script src="<?=base_url('public/assets/template/');?>assets/js/jquery-3.7.1.min.js"></script>
      <!-- Bootstrap min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/bootstrap.min.js"></script>
      <!-- Swiper bundle min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/swiper-bundle.min.js"></script>
      <!-- Counterup min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/jquery.counterup.min.js"></script>
      <!-- Wow min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/wow.min.js"></script>
      <!-- Magnific popup min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/magnific-popup.min.js"></script>
      <!-- Nice select min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/nice-select.min.js"></script>
      <!-- Pace min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/pace.min.js"></script>
      <!-- Isotope pkgd min Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/isotope.pkgd.min.js"></script>
      <!-- Waypoints Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/jquery.waypoints.js"></script>
      <!-- Script Js -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/script.js"></script>
      <!-- Day / Dark Theme Mode Manager -->
      <script src="<?=base_url('public/assets/template/');?>assets/js/theme.js"></script>



<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script src="<?=base_url('public/assets/template/');?>assets/js/main.js"></script>
    
      <script src="<?=base_url('public/assets/js/sweetalert.js');?>"></script>
      <script src="<?= base_url('public/assets/js/toastr.min.js') ;?>"></script>
      <script src="<?=base_url('public/assets/js/app.js');?>" ></script>
      <script>
           App.init({
            'siteUrl' : '<?=base_url()?>'
          })

              $(document).ready(function () {
            if ($('.banner__slider').length) {
                $('.banner__slider').slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    speed: 900,
                    arrows: true,
                    dots: true,
                    infinite: true,
                    fade: true,
                    pauseOnHover: true,
                    prevArrow: '<button type="button" class="slick-prev banner-nav-btn banner-nav-prev" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next banner-nav-btn banner-nav-next" aria-label="Next Slide"><i class="fa-solid fa-chevron-right"></i></button>'
                });
            }
        });



    
    var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?47253';
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url;
    var options = {
  "enabled":true,
  "chatButtonSetting":{
      "backgroundColor":"#4dc247",
      "ctaText":"",
      "borderRadius":"25",
      "marginLeft":"0",
      "marginBottom":"100",
      "marginRight":"25",
      "position":"right",
      "z-index":"9999"
  },
  "brandSetting":{
      "brandName":"<?= getappdata('company_name') ?>",
      "brandSubTitle":"Neon Lights",
      "brandImg":"<?= getappdata('applogo') ?>",
      "welcomeText":"Hi there!\nHow can I help you?",
      "messageText":"",
      "backgroundColor":"#0a5f54",
      "ctaText":"Start Chat",
      "borderRadius":"25",
      "autoShow":false,
      "phoneNumber":"<?= getappdata('phone') ?>"
  }
};
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
 var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
    </script>
    <script src="<?=base_url('public/assets/js/cart.js');?>"></script>
    <?= view('frontend/inc/exit_popup') ?>
    <script src="<?=base_url('public/assets/template/');?>assets/js/exit-popup.js"></script>
    <?= view('frontend/inc/chatbot') ?>
    <script src="<?=base_url('public/assets/template/');?>assets/js/chatbot.js"></script>
    </body>
 
 </html>