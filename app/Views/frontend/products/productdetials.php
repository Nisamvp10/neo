<?= view('frontend/inc/header') ?>
<link href="https://fonts.googleapis.com/css2?
family=Pacifico&
family=Great+Vibes&
family=Orbitron&
family=Poppins:wght@300;400;500;600&
family=Roboto:wght@300;400;500;700&
family=Montserrat:wght@400;500;600&
family=Lobster&
family=Oswald:wght@300;400;500&
family=Raleway:wght@300;400;500;600&
family=Playfair+Display:wght@400;500;600&
family=Anton&
family=Dancing+Script:wght@400;500;600&
display=swap" rel="stylesheet">
<main>
     <section class="page-banner bg-image d-none pt-130 pb-130 position-relative" data-background="<?=base_url('public/assets/template/assets/images/inner-banner.jpg')?>">
        <div class="bread-overlay"></div>
            <div class="container position-relative z-index-9">
                <h2 class="wow fadeInUp mb-15" data-wow-duration="1.1s" data-wow-delay=".1s"><?=$pageTitle?></h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-duration="1.3s" data-wow-delay=".3s">
                  <a href="#" class="primary-hover"><i class="fa-solid fa-house me-1"></i> Home <i
                            class="fa-regular text-white fa-angle-right"></i></a>
                    <a href="#" class="primary-hover"><?=$page?> <i class="fa-regular text-white fa-angle-right"></i></a>
                    <span><?=$pageTitle?> </span>
                </div>
            </div>
        </section>

          <section class="shop-single<?= (($product['product_type'] ?? 1) != 1) ? ' neo-custom-shop-single' : ' pt-150 pb-130 '; ?>">
            <div class="container">
                <!-- product-details area start here -->
                 <?php if( $product['product_type'] == 1): ?>
                    <?= view('frontend/products/product_detail', ['product' => $product,'productSize' => $productSize,'productAddon' => $productAddon,'productColor' => $productColor,'productVariantImages' => $productVariantImages]); ?>
                <?php else: ?>
                     <?= view('frontend/products/product_custom_detail', ['product' => $product,'productSize' => $productSize,'productAddon' => $productAddon,'productColor' => $productColor,'productVariantImages' => $productVariantImages,'productFonts' => $productFonts ?? []]); ?>
                <?php endif ?>
                <!-- product-details area end here -->

                <!-- description review area start here -->
                <div class="shop-singe-tab pt-4">
                    <ul class="nav nav-pills mb-4 bor-top bor-bottom py-2 gap-3">
                        <li class="nav-item">
                            <a href="#description" data-bs-toggle="tab" class="nav-link ps-0 pe-3 active">
                                <h4 class="mb-0" style="font-size: 18px; font-weight: 600; text-transform: none;">Description</h4>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#review" data-bs-toggle="tab" class="nav-link">
                                <h4 class="mb-0" style="font-size: 18px; font-weight: 600; text-transform: none;">What&rsquo;s in the box?</h4>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div id="description" class="tab-pane fade show active">
                            <p class="pb-4 text-justify">
                                Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!
Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!
                            </p>
                            <p class="pb-4 text-justify"> Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

 Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

</p>
                            <p class="text-justify">Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

</p>
                        </div>
                        <div id="review" class="tab-pane fade">
                          
                                                      <p class="pb-4 text-justify">
                                Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!
Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!



                            </p>
                            <p class="pb-4 text-justify"> Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

 Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

</p>
                            <p class="text-justify">Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

Neon Attack’s neon signs are handcrafted with advanced 2nd gen LED on high-quality 6MM transparent acrylic. Energy-efficient, durable, and easy to install—perfect for any space!

</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- description review area end here -->
        </section>

<?= view('frontend/inc/footerLink') ?>
<script src="<?=base_url('public/assets/js/cart.js')?>"></script>
<script>
var thumbSwiper = null;
var shopSwiper = null;

function escapeNormalGalleryAttr(val) {
    if (val === null || val === undefined) return '';
    return String(val)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function initNormalProductGallery(images) {
    var mainEl = document.getElementById('neoNormalMainSwiper');
    var thumbEl = document.getElementById('neoNormalThumbSwiper');
    if (!mainEl || !thumbEl) {
        return;
    }

    if (mainEl.swiper) {
        mainEl.swiper.destroy(true, true);
    }
    if (thumbEl.swiper) {
        thumbEl.swiper.destroy(true, true);
    }

    if (Array.isArray(images) && images.length > 0) {
        var mainSlidesHtml = '';
        var thumbSlidesHtml = '';
        images.forEach(function (item) {
            var imgUrl = escapeNormalGalleryAttr(item.image || '');
            var altText = escapeNormalGalleryAttr(item.alt || 'Product image');
            var colorKey = escapeNormalGalleryAttr(String(item.alt || '').toLowerCase());
            mainSlidesHtml += '<div class="swiper-slide" data-color="' + colorKey + '"><img src="' + imgUrl + '" alt="' + altText + '"></div>';
            thumbSlidesHtml += '<div class="swiper-slide slide-smoll" data-color="' + colorKey + '"><img src="' + imgUrl + '" alt="' + altText + '"></div>';
        });

        var mainWrapper = mainEl.querySelector('.swiper-wrapper');
        var thumbWrapper = thumbEl.querySelector('.swiper-wrapper');
        if (mainWrapper) mainWrapper.innerHTML = mainSlidesHtml;
        if (thumbWrapper) thumbWrapper.innerHTML = thumbSlidesHtml;

        var navBtns = mainEl.querySelectorAll('.neo-gallery-nav');
        navBtns.forEach(function (btn) {
            btn.classList.toggle('d-none', images.length <= 1);
        });
    }

    thumbSwiper = new Swiper('#neoNormalThumbSwiper', {
        loop: false,
        spaceBetween: 10,
        slidesPerView: 4,
        centerInsufficientSlides: true,
        watchSlidesProgress: true,
        breakpoints: {
            0: { slidesPerView: 3, spaceBetween: 8 },
            480: { slidesPerView: 4, spaceBetween: 10 }
        }
    });

    shopSwiper = new Swiper('#neoNormalMainSwiper', {
        loop: false,
        spaceBetween: 10,
        grabCursor: true,
        navigation: {
            nextEl: '#neoNormalMainSwiper .neo-gallery-next',
            prevEl: '#neoNormalMainSwiper .neo-gallery-prev',
        },
        thumbs: {
            swiper: thumbSwiper,
        },
    });
}

function updateNormalColorGallery(colorId) {
    var galleryCfg = window.NEO_NORMAL_COLOR_GALLERY || null;
    if (!galleryCfg) {
        return;
    }

    var key = String(colorId || '');
    var selectedImgs = (galleryCfg.colorImages && Array.isArray(galleryCfg.colorImages[key]) && galleryCfg.colorImages[key].length > 0)
        ? galleryCfg.colorImages[key]
        : (galleryCfg.defaultImages || []);

    initNormalProductGallery(selectedImgs);
}

// SIZE
$(document).on('click', '.sizeItem', function () {
    $('.sizeItem').removeClass('active');
    $(this).addClass('active');
    $(this).find('.sizeRadio').prop('checked', true);
    calculatePrice();

});

// ADDON
$(document).on('click', '.addonBox', function () {
    $(this).toggleClass('active');
    let checkbox = $(this).find('.addonCheckbox');
    checkbox.prop('checked', !checkbox.prop('checked'));
    calculatePrice();
});

// COLOR (Normal Product ONLY — strictly separate from custom product .color_list_btn)
$(document).on('click', '#neoNormalDetailRoot .color_list', function (e) {
    e.preventDefault();
    $('#neoNormalDetailRoot .color_list').removeClass('active');
    $(this).addClass('active');

    var $radio = $(this).find('.colorRadio');
    $radio.prop('checked', true);

    var colorId = $(this).data('color-id') || $radio.val() || '';
    var colorName = $(this).data('color-name') || '';
    if (colorName) {
        $('#neoSelectedColorName').text(colorName);
    }

    updateNormalColorGallery(colorId);
    calculatePrice();
});

// colur button for custom pro
$(document).on('click', '.color_list_btn', function () {

    $('.color_list_btn').removeClass('active');
    $(this).addClass('active');
    $(this).find('.colorRadio').prop('checked', true);
    calculatePrice();
    drawText();
    
});
$('.fontRadio').click(function(){
    let fontId = $(this).val();
    let font = $(this).data('font');
    let price = $(this).data('price');
    // let fontStyle = $('.font-style[data-font="'+font+'"]').addClass('active').find('.font_id').prop('checked', true);
    $('.fontRadio').removeClass('active');
    $(this).addClass('active');
    calculatePrice();
    drawText();
});
// font style
$(document).on('click', '.font-style', function () {
    $('.font-style').removeClass('active');
    $(this).addClass('active');
    $(this).find('.font_id').prop('checked', true);
    calculatePrice();
    drawText();
});

$('#typeofGrapgy').on('keyup change',function(){
    calculatePrice();
    drawText();

     let text = $(this).val().trim();
     let len = text.replace(/\s+/g,'').length;
    if(len < 1){
        len = 1;
    }

    $('.sizeItem').each(function(){
        let width = parseFloat($(this).data('width'));
        let height = parseFloat($(this).data('height'));
        if (isNaN(width) || isNaN(height)) {
            return;
        }
        let rawNewWidth = width * len;
        let displayWidth = Number.isInteger(rawNewWidth) ? String(rawNewWidth) : rawNewWidth.toFixed(1).replace(/\.0$/, '');
        let displayHeight = Number.isInteger(height) ? String(height) : height.toFixed(1).replace(/\.0$/, '');

        if ($(this).find('.sizeWidthVal').length) {
            $(this).find('.sizeWidthVal').text(displayWidth);
            $(this).find('.sizeHeightVal').text(displayHeight);
        } else {
            $(this).find('.sizeText').text(rawNewWidth.toFixed(1) + ' X ' + height);
        }
    });


});
function calculatePrice(){
    // PRODUCT ID
    let productId = <?= $product['id'] ?>;
    // SIZE
    let sizeId = $('.sizeRadio:checked').val();
    // COLOR
    let colorId = $('.colorRadio:checked').val();
    // ADDONS
    let addonIds = [];
    $('.addonCheckbox:checked').each(function(){
        addonIds.push($(this).val());
    });
    // FONT
    let fontId = $('.font_id:checked').val();
    console.log(fontId);
    //lters
    let text = $('#typeofGrapgy').val();
    
    let qty = parseInt($('.qty').val()) || 1;
    $.ajax({
        url : App.getSiteurl()+'calculate-product-price',
        type : "POST",
        data : {
            product_id : productId,
            size_id : sizeId,
            color_id : colorId,
            addon_ids : addonIds,
            font_id : fontId,
            text : text,
            qty : qty,
        },
        dataType : "json",
        success:function(response){
           if(response.success == true){
               $('#productSellingPrice').html(response.salesPrice);
               $('#productPrice').html(response.basePrice);
            }
        }
    });

}
// =========================
// SIZE CLICK
// =========================

$('.sizeRadio').change(function(){
    $('.board-size-list').removeClass('active');
    $(this).closest('.board-size-list').addClass('active');
    calculatePrice();
});

// =========================
// ADDON CLICK
// =========================

$('.addonCheckbox').change(function(){
    $(this).closest('.addonBox').toggleClass('active');
    calculatePrice();
});
// =========================
// COLOR CLICK
// =========================

$('#neoCustomDetailRoot .colorRadio').change(function(){
    calculatePrice();
});

$(document).on('click', '.qtyplus, .qtyminus', function () {
    let qty = parseInt($('.qty').val()) || 1;
    if (qty >=1){
       calculatePrice();
    }

});

// canvas
    $(document).on('keyup change','#preview_font',drawText);

    // =================================
    // LOAD FIRST IMAGE ON READY
    // =================================
    let bgImage = new Image();

        $(document).ready(function()
        {
            if ($('#neoNormalDetailRoot').length) {
                var galleryCfg = window.NEO_NORMAL_COLOR_GALLERY || null;
                if (galleryCfg) {
                    updateNormalColorGallery(galleryCfg.defaultColorId || '');
                } else {
                    initNormalProductGallery(null);
                }
                calculatePrice();
            }

            let firstImage =  '<?=base_url('public/assets/template/assets/images/custbg.png'); ?>';
            // ' validImg($product['product_image'])??''; ?>';

            if ($('#canvas').length) {
                if(firstImage)
                {
                    loadBackground(firstImage);
                }
                else
                {
                    drawText();
                }
            }

            if ($('#neoCustomDetailRoot').length) {
                calculatePrice();
            }
        });

        // Prevent add-on info icon click from toggling the checkbox and show add-on details
        $(document).on('click', '.js-addon-info-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();
            let info = $(this).data('info');
            if (info) {
                if (typeof toastr !== 'undefined') {
                    toastr.info(info, 'Add-On Info', { timeOut: 3000 });
                } else {
                    alert(info);
                }
            }
        });

        // Enlarged canvas lightbox for PREVIEW link
        $(document).on('click', '#neoPreviewFocusBtn', function (e) {
            const c = document.getElementById('canvas');
            const modal = document.getElementById('neoPreviewModal');
            const modalImg = document.getElementById('neoPreviewModalImg');
            if (c && modal && modalImg) {
                e.preventDefault();
                drawText();
                try {
                    modalImg.src = c.toDataURL('image/png');
                    modal.classList.add('is-open');
                } catch (err) {
                    c.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        $(document).on('click', '#neoPreviewModalClose, #neoPreviewModal', function (e) {
            if (e.target === this || e.target.id === 'neoPreviewModalClose') {
                $('#neoPreviewModal').removeClass('is-open');
            }
        });

        function loadBackground(imageUrl)
        {
            bgImage.onload = function()
            {
                drawText();
            };

            bgImage.src = imageUrl;
        }



  // ================= CANVAS PREVIEW =================

    const canvas = document.getElementById("canvas");
    const ctx = canvas ? canvas.getContext("2d") : null;


    function drawText()
    {
        if (!canvas || !ctx) {
            return;
        }
        let text =
            $('#typeofGrapgy').val().trim() || 'Neon Preview';

        let checkedFont = $('.fontRadio:checked');
        let rawFont = checkedFont.data('css-font') || checkedFont.data('font') || 'Arial';
        let fontSpec = (String(rawFont).indexOf("'") !== -1 || String(rawFont).indexOf('"') !== -1 || String(rawFont).indexOf(',') !== -1)
            ? rawFont
            : "'" + rawFont + "'";

        let color =
            $('.colorRadio:checked').data('color') || '#00ffff';

        ctx.clearRect(
            0,
            0,
            canvas.width,
            canvas.height
        );


        if(bgImage.complete && bgImage.src)
        {
            ctx.drawImage(bgImage,0,0,canvas.width,canvas.height);
        }

        let fontSize = 80;
        let maxWidth = canvas.width * 0.70;

        while(fontSize > 20)
        {
            ctx.font = fontSize + "px " + fontSpec;

            if(ctx.measureText(text).width <= maxWidth)
            {
                break;
            }

            fontSize--;
        }

        let x = canvas.width / 2;

        // move text upward like screenshot
        let y = canvas.height * 0.28;

        ctx.textAlign = "center";
        ctx.textBaseline = "middle";

        /*
        |--------------------------------------------------------------------------
        | OUTER GLOW
        |--------------------------------------------------------------------------
        */
        ctx.shadowColor = color;
        ctx.shadowBlur = 80;
        ctx.fillStyle = color;

        ctx.fillText(text,x,y);

        /*
        |--------------------------------------------------------------------------
        | MID GLOW
        |--------------------------------------------------------------------------
        */
        ctx.shadowBlur = 50;

        ctx.fillText(text,x,y);

        /*
        |--------------------------------------------------------------------------
        | INNER GLOW
        |--------------------------------------------------------------------------
        */
        ctx.shadowBlur = 25;

        ctx.fillText(text,x,y);

        /*
        |--------------------------------------------------------------------------
        | WHITE CORE
        |--------------------------------------------------------------------------
        */
        ctx.shadowBlur = 0;
        ctx.fillStyle = "#ffffff";

        ctx.fillText(text,x,y);
    }
    drawText();

</script>