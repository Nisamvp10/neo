<?php

$resolveExistingImgUrl = static function ($rawPath): ?string {
    $rawPath = trim((string) $rawPath);
    if ($rawPath === '') {
        return null;
    }

    if (filter_var($rawPath, FILTER_VALIDATE_URL)) {
        $parsed = parse_url($rawPath);
        $relativePath = ltrim((string) ($parsed['path'] ?? ''), '/');
    } else {
        $relativePath = ltrim($rawPath, '/');
    }

    if ($relativePath === '') {
        return null;
    }

    $filePath = FCPATH . $relativePath;
    if (is_file($filePath)) {
        return base_url($relativePath);
    }

    return null;
};

$extractColorImagePaths = static function ($rawValue): array {
    $rawValue = trim((string) $rawValue);
    if ($rawValue === '') {
        return [];
    }

    $decoded = json_decode($rawValue, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        return array_values(array_filter(array_map(static fn($v) => trim((string) $v), $decoded)));
    }

    if (strpos($rawValue, ',') !== false) {
        return array_values(array_filter(array_map('trim', explode(',', $rawValue))));
    }

    return [$rawValue];
};

$appendUniqueGalleryImage = static function (array &$list, array &$seen, ?string $url, string $alt): void {
    if ($url === null || $url === '' || isset($seen[$url])) {
        return;
    }
    $seen[$url] = true;
    $list[] = [
        'image' => $url,
        'alt'   => $alt,
    ];
};

// 1. Default / Fallback Product Images (from product_management.product_image + product_variant_images)
$defaultProductImages = [];
$defaultSeenUrls      = [];
$productTitleSafe     = trim((string) ($product['product_title'] ?? 'Product'));

$mainImgUrl = $resolveExistingImgUrl($product['product_image'] ?? '');
if ($mainImgUrl !== null) {
    $appendUniqueGalleryImage($defaultProductImages, $defaultSeenUrls, $mainImgUrl, $productTitleSafe);
}

if (!empty($productVariantImages)) {
    foreach ($productVariantImages as $index => $variantImage) {
        if (!empty($variantImage['color_id'])) {
            continue;
        }
        $variantUrl = $resolveExistingImgUrl($variantImage['image'] ?? '');
        $appendUniqueGalleryImage($defaultProductImages, $defaultSeenUrls, $variantUrl, $productTitleSafe . ' - View ' . ($index + 1));
    }
}

if (empty($defaultProductImages)) {
    $defaultProductImages[] = [
        'image' => validImg($product['product_image'] ?? ''),
        'alt'   => $productTitleSafe,
    ];
}

// 2. Collect Color-Specific Images mapped to each color_id (supports single path, comma-separated, JSON array, sibling same-color rows, and color_id-tagged variant images)
$siblingImagesByKey = [];
if (!empty($productColor)) {
    foreach ($productColor as $colorRow) {
        $colorKey = strtolower(trim((string) ($colorRow['color_name'] ?? ''))) . '|' . strtolower(trim((string) ($colorRow['color_code'] ?? '')));
        if (!isset($siblingImagesByKey[$colorKey])) {
            $siblingImagesByKey[$colorKey] = [];
        }
        foreach ($extractColorImagePaths($colorRow['preview_image'] ?? '') as $pathItem) {
            $resolved = $resolveExistingImgUrl($pathItem);
            if ($resolved !== null && !in_array($resolved, $siblingImagesByKey[$colorKey], true)) {
                $siblingImagesByKey[$colorKey][] = $resolved;
            }
        }
    }
}

$colorImagesById = [];
if (!empty($productColor)) {
    foreach ($productColor as $colorRow) {
        $cId       = (string) ($colorRow['id'] ?? '');
        $cName     = trim((string) ($colorRow['color_name'] ?? 'Color'));
        $cKey      = strtolower($cName) . '|' . strtolower(trim((string) ($colorRow['color_code'] ?? '')));
        $list      = [];
        $seenColor = [];

        foreach ($extractColorImagePaths($colorRow['preview_image'] ?? '') as $pathItem) {
            $appendUniqueGalleryImage($list, $seenColor, $resolveExistingImgUrl($pathItem), $cName);
        }

        if (!empty($productVariantImages)) {
            foreach ($productVariantImages as $variantImage) {
                if ((string) ($variantImage['color_id'] ?? '') === $cId && $cId !== '') {
                    $appendUniqueGalleryImage($list, $seenColor, $resolveExistingImgUrl($variantImage['image'] ?? ''), $cName);
                }
            }
        }

        if (!empty($siblingImagesByKey[$cKey])) {
            foreach ($siblingImagesByKey[$cKey] as $siblingUrl) {
                $appendUniqueGalleryImage($list, $seenColor, $siblingUrl, $cName);
            }
        }

        $colorImagesById[$cId] = $list;
    }
}

// 3. Default / Preselected Color on initial page load
$defaultColor       = $productColor[0] ?? null;
$defaultColorId     = $defaultColor['id'] ?? '';
$defaultColorName   = trim((string) ($defaultColor['color_name'] ?? ''));
$initialColorImgs   = ($defaultColorId !== '' && !empty($colorImagesById[(string) $defaultColorId]))
    ? $colorImagesById[(string) $defaultColorId]
    : $defaultProductImages;

// Determine initial active variant (if product has active variants)
$defaultVariant   = !empty($productVariants) ? $productVariants[0] : null;
$defaultVariantId = $defaultVariant['id'] ?? '';

$initialGalleryImgs = $initialColorImgs;
if ($defaultVariant && !empty($defaultVariant['variant_image'])) {
    $vImgUrl = $resolveExistingImgUrl($defaultVariant['variant_image']);
    if ($vImgUrl !== null) {
        $vAlt = trim((string) ($defaultVariant['variant_name'] ?? $productTitleSafe));
        $initialGalleryImgs = array_merge([['image' => $vImgUrl, 'alt' => $vAlt]], array_values(array_filter(
            $initialColorImgs,
            static fn($row) => ($row['image'] ?? '') !== $vImgUrl
        )));
    }
}

$mainProductImages = ['images' => $initialGalleryImgs];

// Product Price
$productPrice = $product['price'] ?? 0;
// product size first showing low size price
$priceInfo = lowPrizesizeItem($product['id']);
$defaultitemPrice = $priceInfo['extra_price'] ?? 0;
$defaultSizeId = $priceInfo['id'] ?? ($productSize[0]['id'] ?? '');

$pricedata = findProductPrice($product['id']);
$hasOffer  = !empty($pricedata['hasOffer']) && (float) ($pricedata['salesPrice'] ?? 0) < (float) ($pricedata['price'] ?? 0);
$discPctVal = (float) ($pricedata['discountPercentage'] ?? 0);
$discBadge  = ($hasOffer && $discPctVal > 0) ? (rtrim(rtrim(number_format($discPctVal, 2), '0'), '.') . '% OFF') : '';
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
        position: relative;
    }
    .color-wrap .color_list.active {
        border-color: #1CE8E8;
        outline: 2px solid #0C9F9F;
        outline-offset: 2px;
        transform: scale(1.1);
        box-shadow: 0 0 12px rgba(28, 232, 232, 0.45);
    }
    .sizeItem,
    .addonBox,
    .color_list {
        cursor: pointer;
    }
    .neo-normal-gallery {
        position: relative;
    }
    .neo-normal-gallery .shop-single-slide {
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }
    .neo-normal-gallery .shop-single-slide .swiper-slide img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        display: block;
        border-radius: 16px;
    }
    .neo-gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        width: 38px;
        height: 38px;
        border-radius: 99px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(5, 8, 13, 0.7);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .neo-gallery-nav:hover {
        background: #0C9F9F;
        border-color: #1CE8E8;
    }
    .neo-gallery-prev { left: 12px; }
    .neo-gallery-next { right: 12px; }
    .neo-normal-gallery .shop-slider-thumb .slide-smoll {
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid transparent;
        opacity: 0.65;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .neo-normal-gallery .shop-slider-thumb .slide-smoll.swiper-slide-thumb-active,
    .neo-normal-gallery .shop-slider-thumb .slide-smoll:hover {
        border-color: #1CE8E8;
        opacity: 1;
    }
    .neo-normal-gallery .shop-slider-thumb .slide-smoll img {
        width: 100%;
        height: 86px;
        object-fit: cover;
        display: block;
    }
    .neo-variant-card {
        padding: 10px 14px;
        border: 1.5px solid #CBD5E1;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.22s ease;
        min-width: 118px;
        background: transparent;
    }
    .neo-variant-card.active {
        background: #0C9F9F;
        border-color: #1CE8E8;
        color: #FFFFFF;
        box-shadow: 0 0 16px rgba(28, 232, 232, 0.3);
    }
    .neo-variant-card.active small,
    .neo-variant-card.active .neo-variant-oldprice {
        color: rgba(255, 255, 255, 0.85) !important;
    }
    .neo-offer-badge {
        display: inline-block;
        background: rgba(16, 185, 129, 0.16);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.4);
        border-radius: 99px;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 10px;
    }
    @media (max-width: 575px) {
        .neo-normal-gallery .shop-slider-thumb .slide-smoll img {
            height: 68px;
        }
    }
</style>
<div id="neoNormalDetailRoot" class="product-details-single pb-40">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="image img neo-normal-gallery">
                <div class="swiper shop-single-slide" id="neoNormalMainSwiper">
                    <div class="swiper-wrapper">
                        <?php foreach($mainProductImages['images'] as $image):?>
                        <div class="swiper-slide" data-color="<?= esc(strtolower($image['alt'])) ?>">
                            <img src="<?= esc($image['image']) ?>" alt="<?= esc($image['alt']) ?>">
                        </div>
                        <?php endforeach;?>
                    </div>
                    <button type="button" class="neo-gallery-nav neo-gallery-prev<?= count($mainProductImages['images']) <= 1 ? ' d-none' : '' ?>" aria-label="Previous image">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="neo-gallery-nav neo-gallery-next<?= count($mainProductImages['images']) <= 1 ? ' d-none' : '' ?>" aria-label="Next image">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
                <div class="mt-3 swiper shop-slider-thumb" id="neoNormalThumbSwiper">
                    <div class="swiper-wrapper">
                         <?php foreach($mainProductImages['images'] as $image):?>
                        <div class="swiper-slide slide-smoll" data-color="<?= esc(strtolower($image['alt'])) ?>">
                            <img src="<?= esc($image['image']) ?>" alt="<?= esc($image['alt']) ?>">
                        </div>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="content h24">
                <h3 class="pb-2 primary-color"><?= esc($product['product_title'] ?? ''); ?></h3>
                <div class="star primary-color pb-2">
                    <span><i class="fa-solid fa-star sm-font"></i></span>
                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star sm-font"></i></span>
                                    <span><i class="fa-solid fa-star-half-stroke sm-font"></i></span>
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-3 pb-2">
                                    <h2 class="custTitle mb-0" id="productSellingPrice"><?= money_format_custom($pricedata['salesPrice']); ?></h2>
                                    <span class="text-decoration-line-through total_price <?= $hasOffer ? '' : 'd-none' ?>" id="productPrice"><?= money_format_custom($pricedata['price']); ?></span>
                                    <span class="neo-offer-badge <?= $discBadge !== '' ? '' : 'd-none' ?>" id="productDiscountBadge"><?= esc($discBadge) ?></span>
                                </div>
                                <?php if (!empty($product['short_description'])): ?>
                                <p class="text-justify mb-3 mt-1" style="opacity: 0.88;">
                                    <?= esc($product['short_description']); ?>
                                </p>
                                <?php endif; ?>
                              
                            </div>
                            <div class="row">
                                <form id='cartForm' method='POST' accept-charset="UTF-8" class='' action="<?= site_url('cart/add') ?>">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?? ''; ?>">
                                    <input type="hidden" name="variant_id" id="selectedVariantInput" value="<?= esc((string) $defaultVariantId) ?>">
                                <div class="col-lg-12">
                                    <div class="details-area align-items-center">
                                        <?php if (!empty($productVariants)): ?>
                                        <div class="py-3 bor-top bor-bottom">
                                            <h4 class="pe-3 text-sm mb-2">Choose Variant</h4>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($productVariants as $variant):
                                                    $vEval   = \App\Libraries\ProductOfferPricing::evaluate($variant);
                                                    $isDefV  = ((string) $defaultVariantId === (string) $variant['id']);
                                                    $vImgUrl = !empty($variant['variant_image']) ? ($resolveExistingImgUrl($variant['variant_image']) ?? '') : '';
                                                ?>
                                                <div class="neo-variant-card variantItem <?= $isDefV ? 'active' : '' ?>"
                                                     data-variant-id="<?= (int) $variant['id'] ?>"
                                                     data-variant-name="<?= esc($variant['variant_name']) ?>"
                                                     data-variant-desc="<?= esc($variant['variant_description'] ?? '') ?>"
                                                     data-variant-features="<?= esc($variant['features_specs'] ?? '') ?>"
                                                     data-variant-image="<?= esc($vImgUrl) ?>">
                                                    <div class="fw-semibold text-sm"><?= esc($variant['variant_name']) ?></div>
                                                    <div class="d-flex align-items-center gap-2 mt-1">
                                                        <small class="fw-bold"><?= money_format_custom($vEval['selling_price']) ?></small>
                                                        <?php if ($vEval['has_active_offer']): ?>
                                                            <small class="text-decoration-line-through neo-variant-oldprice opacity-75"><?= money_format_custom($vEval['regular_price']) ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php
                                                $defVDesc = trim((string) ($defaultVariant['variant_description'] ?? ''));
                                                $defVFeat = trim((string) ($defaultVariant['features_specs'] ?? ''));
                                            ?>
                                            <div id="neoActiveVariantMeta" class="mt-2 p-2 rounded border border-secondary-subtle <?= ($defVDesc === '' && $defVFeat === '') ? 'd-none' : '' ?>">
                                                <div id="neoActiveVariantDesc" class="small"><?= esc($defVDesc) ?></div>
                                                <div id="neoActiveVariantFeatures" class="small opacity-75 mt-1"><?= nl2br(esc($defVFeat)) ?></div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(!empty($productSize)):?>
                                        <div class="category flex-wrap mt-4 d-flex py-3 bor-top bor-bottom align-items-center">
                                            <h4 class="pe-3 text-sm mb-0">Size</h4>
                                            <?php foreach($productSize as $key=> $size):?>
                                                <div class="board-size-list sizeItem <?=($defaultSizeId == $size['id']) ? 'active' : '' ?> ">
                                                <input class="sizeRadio visually-hidden" type="radio" name="size_id" value="<?= $size['id'] ?? ''; ?>" <?= ($defaultSizeId == $size['id']) ? 'checked' : '' ?>>
                                                <label class="mb-0"><?= esc($size['width'].' X '.$size['height'] ?? ''); ?></label></div>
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
                                        <div class="py-3 bor-bottom">
                                            <div class="d-flex align-items-center">
                                                <h4 class="pe-2 text-sm mb-0">Color:</h4>
                                                <span id="neoSelectedColorName" class="text-sm fw-medium primary-color"><?= esc($defaultColorName) ?></span>
                                            </div>
                                            <div class="d-grid color-wrap">
                                           <?php foreach($productColor as $color):
                                                $isDefaultColor = ((string) $defaultColorId === (string) ($color['id'] ?? ''));
                                           ?>
                                                <label class="color_list m-0 primary-hover <?= $isDefaultColor ? 'active' : '' ?>"
                                                       style="background-color: <?= esc($color['color_code']) ?>"
                                                       title="<?= esc($color['color_name']) ?>"
                                                       aria-label="<?= esc($color['color_name']) ?>"
                                                       data-color-id="<?= (int) ($color['id'] ?? 0) ?>"
                                                       data-color-name="<?= esc($color['color_name']) ?>"
                                                       data-color="<?= esc(strtolower($color['color_name'])) ?>">
                                                    <input type="radio"
                                                           class="colorRadio visually-hidden"
                                                           name="color_id"
                                                           value="<?= (int) ($color['id'] ?? 0) ?>"
                                                           <?= $isDefaultColor ? 'checked' : '' ?>>
                                                </label>
                                            <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endif;?>
                                        <?php if (!empty($productInstallation) && (int) ($productInstallation['installation_required'] ?? 0) === 1 && (float) ($productInstallation['installation_charges'] ?? 0) > 0): ?>
                                        <div class="py-3 bor-bottom">
                                            <label class="d-flex align-items-center gap-2 cursor-pointer mb-0">
                                                <input type="checkbox" name="include_installation" id="includeInstallationChk" value="1" class="form-check-input mt-0">
                                                <span class="text-sm fw-medium">Add Professional Installation (+<?= money_format_custom($productInstallation['installation_charges']) ?>)</span>
                                            </label>
                                        </div>
                                        <?php endif; ?>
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
<script>
window.NEO_NORMAL_COLOR_GALLERY = <?= json_encode([
    'defaultImages'  => $defaultProductImages,
    'colorImages'    => $colorImagesById,
    'defaultColorId' => $defaultColorId,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>