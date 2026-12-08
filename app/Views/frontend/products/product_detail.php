<?php

$mainProductImages = [];

if (!empty($product['product_image'])) {
    $mainProductImages['images'][] =[
        'image'=>     validImg($product['product_image']),
        'alt'=>'product',
    ];
}

if (!empty($productVariantImages)) {
    foreach ($productVariantImages as $index => $variantImage) {
        $mainProductImages['images'][] = [
            'image'=>validImg($variantImage['image']),
            'alt'=>'gallery'.$index,
        ];
    }
}

if (!empty($productColor)) {
    foreach ($productColor as $color) {
        $mainProductImages['images'][] = [
            'image'=>validImg($color['preview_image']),
            'alt'=> $color['color_name']
        ];
    }
}
// Product Price
$productPrice = $product['price'] ?? 0;
// product size first showing low size price
$priceInfo = lowPrizesizeItem($product['id']);
$defaultitemPrice = $priceInfo['extra_price'];
$defaultSizeId = $priceInfo['id'];

$totalPrice = $productPrice+$defaultitemPrice ?? 0;
// discount calculation 
$comparePrice = $product['compare_price'] ?? 0;
$discountPercent = 0;
$sellingPrice = 0;

if ($comparePrice > 0) {
    $discountPercent = ($totalPrice / 100) * $comparePrice;
    $sellingPrice = $totalPrice - $discountPercent;
}else{
    $sellingPrice = $totalPrice;
}
$pricedata = findProductPrice($product['id']);
?>

<style>
    .board-size-list {
        padding: 12px 15px;
        border: 1px solid #CBD5E1;
        border-radius: 12px;
        margin-right: 12px;
        transition: all 0.25s ease-in-out;
    }
    .board-size-list:last-child {
        margin-right: 0;
    }
    .board-size-list.active {
        background: #0C9F9F;
        border-color: #0C9F9F;
        color: #FFFFFF;
        box-shadow: 0 0 18px rgba(28, 232, 232, 0.35);
    }
    .addOn-wrap {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 12px;
    }
    .color-wrap {
        grid-template-columns: repeat(auto-fit, 36px);
        justify-content: flex-start;
        gap: 12px;
        display: grid;
        margin-top: 12px;
    }
    .color-wrap .color_list {
        cursor: pointer;
        width: 36px;
        height: 36px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 99px;
        border: 2px solid #CBD5E1;
        transition: all 0.25s ease-in-out;
    }
    .color-wrap .color_list.active {
        border-color: #1CE8E8;
        box-shadow: 0 0 12px rgba(28, 232, 232, 0.35);
    }
    .sizeItem,
    .addonBox,
    .color_list {
        cursor: pointer;
    }
</style>
<div class="product-details-single pb-40 d-none">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="image img">
                <div class="swiper shop-single-slide">
                    <div class="swiper-wrapper">
                        <?php foreach($mainProductImages['images'] as $image):?>
                        <div class="swiper-slide" data-color="<?= strtolower($image['alt']) ?>">
                            <img src="<?= $image['image'] ?>" alt="<?= $image['alt'] ?>">
                        </div>
                        <?php endforeach;?>
                       
                    </div>
                </div>
                <div class="mt-3 swiper shop-slider-thumb">
                    <div class="swiper-wrapper">
                         <?php foreach($mainProductImages['images'] as $image):?>
                        <div class="swiper-slide slide-smoll" data-color="<?= strtolower($image['alt']) ?>">
                            <img src="<?= $image['image'] ?>" alt="<?= $image['alt'] ?>" style="height: 100px;">
                        </div>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="content h24">
                <h3 class="pb-2 primary-color"><?= $product['product_title'] ?? ''; ?> 123 </h3>
                <div class="star primary-color pb-2">
                    <span><i class="fa-solid fa-star sm-font"></i></span>
                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star-half-stroke sm-font"></i></span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">

                                    <h2 class="custTitle" id="productSellingPrice"><?= money_format_custom($pricedata['salesPrice']); ?></h2>
                                    <?=($pricedata['discountAmount'] >0 ?'<span class="pb-3 text-decoration-line-through total_price" id="productPrice">'.money_format_custom($pricedata['price']).'</span>'  :'') ;?>
                                </div>
                                <!-- <h4 class="pb-2 primary-color">Product Description</h4> -->
                                <p class="text-justify mb-10 d-none">
                                    <?= $product['short_description'] ?? ''; ?>
                                 </p>
                              
                            </div>
                            <div class="row">
                                <form id='cartForm' method='POST' accept-charset="UTF-8" class='' action="<?= site_url('cart/add') ?>">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?? ''; ?>">
                                <div class="col-lg-12">
                                    <div class="details-area align-items-center">
                                        <?php if(!empty($productSize)):?>
                                        <div class="category flex-wrap mt-4 d-flex py-3 bor-top bor-bottom align-items-center">
                                            <h4 class="pe-3 text-sm mb-0">Size</h4>
                                            <?php foreach($productSize as $key=> $size):?>
                                                <div class="board-size-list sizeItem <?=($defaultSizeId == $size['id']) ? 'active' : '' ?> ">
                                                <input class="sizeRadio visually-hidden" type="radio" name="size_id" value="<?= $size['id'] ?? ''; ?>" id=""  <?= ($key == 0) ? 'checked' : '' ?>>
                                                <label class="" for=""><?= $size['width'].' X '.$size['height'] ?? ''; ?></label></div>
                                            <?php endforeach;?>
                                        </div>
                                        <?php endif;?>
                                      <?php if(!empty($productAddon)): ?>
                                        <div class="py-3 bor-bottom">
                                            <h4 class="pe-3 text-sm mb-0">Add-ons</h4>

                                            <div class="d-grid addOn-wrap">

                                                <?php foreach($productAddon as $addon): ?>
                                                    <label class="board-size-list m-0 addonBox primary-hover">

                                                        <p class="mb-1"><?= $addon['addon_name'] ?? ''; ?></p>

                                                        <small class="d-block">
                                                            <?= money_format_custom($addon['addon_price'] ?? ''); ?>
                                                        </small>

                                                        <input type="checkbox"
                                                            class="addonCheckbox visually-hidden"
                                                            name="addon_ids[]"
                                                            value="<?= $addon['id'] ?? ''; ?>">

                                                    </label>
                                                <?php endforeach; ?>

                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(!empty($productColor)):?>
                                        <div class=" py-3 bor-bottom">
                                            <h4 class="pe-3 text-sm mb-0">Color</h4>
                                            <div class="d-grid color-wrap">
                                           <?php foreach($productColor as $color): ?>
                                                <label class="color_list m-0 primary-hover" style="background-color: <?= $color['color_code'] ?>" data-color="<?= strtolower($color['color_name']) ?>" >
                                                    <input type="radio" class="colorRadio visually-hidden" name="color_id" value="<?= $color['id'] ?>">
                                                </label>
                                            <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endif;?>
                                        <div class="d-flex flex-wrap align-items-center py-3 bor-bottom">
                                            <h4 class="pe-3 text-sm mb-0">Share</h4>
                                            <div class="social-media">
                                                <a href="#" class="mx-2 primary-color secondary-hover">
                                                    <i class="fa-brands fa-facebook-f"></i></a>
                                                <a href="#" class="mx-2 primary-color secondary-hover">
                                                    <i class="fa-brands fa-twitter"></i></a>
                                                <a href="#" class="mx-2 primary-color secondary-hover">
                                                    <i class="fa-brands fa-linkedin-in"></i></a>
                                                <a href="#" class="mx-2 primary-color secondary-hover">
                                                    <i class="fa-brands fa-instagram"></i></a>
                                                <a href="#" class="mx-2 primary-color secondary-hover">
                                                    <i class="fa-brands fa-pinterest-p"></i></a>
                                            </div>
                                        </div>
                                        <div class="cart-wrp py-4">
                                            <div class="cart-quantity">
                                                <div id='myform' method='POST' class='quantity' action='#'>
                                                    <input type='button' value='-' class='qtyminus minus'>
                                                    <input type='text' min='1' name='qty' value='1' class='qty'>
                                                    <input type='button' value='+' class='qtyplus plus'>
                                           </div>
                                            </div>
                                            <!-- <div class="discount">
                                                <input type="text" placeholder="Enter Discount Code">
                                            </div> -->
                                        </div>
                                        <div class="d-sm-flex align-items-center justify-content-between">
                                            <button type="submit" class="d-block text-center btn-two mt-0 mb-xs-5" id="cart-btn" style="border-radius: 99px; background-color: #0C9F9F; color: #FFFFFF; border-color: #0C9F9F;"><span><i class="fa-solid fa-basket-shopping pe-2"></i>Add to cart</span></button>
                                            <!-- <a href="<?=base_url('checkout');?>" class="btn-card-details w-auto" ><span><i class="fa fa-money pe-2"></i>Proceed to Checkout</span></a> -->
                                           </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>