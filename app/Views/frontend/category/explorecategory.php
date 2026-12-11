<!-- Category area start here -->
<section class="category-area explore_category">
    <div class="container">
        <div class="sub-title wow fadeInUp text-left mb-65" data-wow-delay=".1s">
            <h2 class="premium-section-title"><span class="title-icon"></span> Explore Our Collections  <span class="title-icon"></span>
            </h3>
        </div>
        <div class="swiper category__exp_slider">
            <div class="swiper-wrapper">
                <?php
                        $mainCate = services();
                        if(!empty($mainCate)) {
                            foreach($mainCate as $categories) {
                                ?>
                <div class="swiper-slide">
                    <div class="category__item text-left">
                        <a href="<?=base_url('collections/').$categories['slug'];?>" class="category__image d-block">
                            <img src="<?=validImg($categories['cate_image'])?>" alt="image">
                        </a>
                        <h4 class="mt-10">
                            <a href="<?=base_url('collections/').$categories['slug'];?>">
                                <?=$categories['category'];?>
                            </a>
                            <svg width="23" height="24" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="11.4219" cy="12.1406" r="11.4219" fill="#37b1a6"></circle>
                            <path d="M9.78906 15.5703L12.9805 12.3789L9.78906 9.1875" stroke="black" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </h4>
                    </div>
                </div>

                <?php
                            }
                        }?>
            </div>
        </div>
    </div>
</section>
<!-- Category area end here -->

<!-- Ad banner area start here -->