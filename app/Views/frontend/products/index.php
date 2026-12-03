<?= view('frontend/inc/header') ?>

<main class="main-area fix">
  <section class="about-hero breadcrumb__area breadcrumb__bg">

    <div class="container-custom">

        <div class="hero-content">

            <div class="section-label">
              <a href="<?=base_url();?>">Home > </a> Products
            </div>

           

            <p>
                Neon Stories is more than just a signage brand —
                we are creators of light, emotion and identity.
                We design and craft custom neon signs that bring
                brands, spaces and stories to life.
            </p>


        </div>


        <div class="hero-image">

            <img src="<?=base_url('public/assets/template/');?>assets/images/about-hero.png"
                 alt="Custom neon signage">

        </div>

    </div>

</section>

    <section class="product-area pt-50 pb-50">
            <div class="container">
                <div
                    class="product__wrp pb-30 mb-65 bor-bottom d-flex flex-wrap align-items-center justify-content-xl-between justify-content-center">
                    <div class="section-header d-flex align-items-center wow fadeInUp" data-wow-delay=".1s">
                        <span class="title-icon mr-10"></span>
                        <h2><?php echo $page; ?></h2>
                    </div>
                    
                </div>
                <div class="tab-content">
                    <div id="latest-item" class="tab-pane fade show active">
                        <?= view('frontend/products/custom_products',['products' => $products]) ?>
                  
                </div>
            </div>
        </section>



            <!-- banner-area-end -->
            <!-- about-area -->
            
                


                



                    

                    



                    


                    


    



            </main>


<?= view('frontend/inc/footerLink') ?>

<script>
    $(document).ready(function() {
        // Smooth scroll to product section
        $('.tg-btn-three').on('click', function(e) {
            e.preventDefault();
            var target = $(this).attr('href');
            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 1000);
        });
    });


</script>
