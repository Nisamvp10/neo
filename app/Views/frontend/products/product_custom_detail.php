<?php

$mainProductImages = [];

if (!empty($product['product_image'])) {
    $mainProductImages['images'][] = [
        'image' => validImg($product['product_image']),
        'alt'   => 'product',
    ];
}

if (!empty($productVariantImages)) {
    foreach ($productVariantImages as $index => $variantImage) {
        $mainProductImages['images'][] = [
            'image' => validImg($variantImage['image']),
            'alt'   => 'gallery' . $index,
        ];
    }
}

if (!empty($productColor)) {
    foreach ($productColor as $color) {
        $mainProductImages['images'][] = [
            'image' => validImg($color['preview_image']),
            'alt'   => $color['color_name']
        ];
    }
}

// Product Price
$productPrice = $product['price'] ?? 0;
// Lowest price size default
$priceInfo = lowPrizesizeItem($product['id']);
$defaultitemPrice = $priceInfo['extra_price'] ?? 0;
$defaultSizeId = $priceInfo['id'] ?? ($productSize[0]['id'] ?? '');
// Lowest price font default
$defaultFontInfo = getLowpriceFont($product['id']);
$defaultFontPrice = $defaultFontInfo['base_price'] ?? 0;
$totalPrice = $productPrice + $defaultitemPrice + $defaultFontPrice;
$defaultFontId = $defaultFontInfo['id'] ?? ($productFonts[0]['id'] ?? '');
$defaultColorId = $productColor[0]['id'] ?? '';

// Discount calculation
$comparePrice = $product['compare_price'] ?? 0;
$discountPercent = 0;
$sellingPrice = 0;

if ($comparePrice > 0) {
    $discountPercent = ($totalPrice / 100) * $comparePrice;
    $sellingPrice = $totalPrice - $discountPercent;
} else {
    $sellingPrice = $totalPrice;
}
$pricedata = findProductPrice($product['id']);

// Map common neon font names cleanly so font selector tiles and canvas render authentic distinct styles
$fontFamilyMap = [
    'passionate' => "'Passionate', 'Great Vibes', cursive",
    'delight'    => "'Delight', 'Dancing Script', cursive",
    'dreamy'     => "'Dancing Script', cursive",
    'flawsy'     => "'Sacramento', cursive",
    'original'   => "'Bebas Neue', 'Oswald', sans-serif",
    'classic'    => "'Cinzel', serif",
    'ego'        => "'Satisfy', cursive",
    'funky'      => "'Lobster', cursive",
    'chic'       => "'Satisfy', 'Great Vibes', cursive",
    'classy'     => "'Playfair Display', serif",
    'robo'       => "'Orbitron', sans-serif",
    'romantic'   => "'Alex Brush', cursive",
    'charming'   => "'Pacifico', cursive",
    'quirky'     => "'Caveat', cursive",
    'stylish'    => "'Allura', cursive",
];

$resolveFontFamily = static function (string $fontName) use ($fontFamilyMap): string {
    $normalized = strtolower(trim($fontName));
    if (isset($fontFamilyMap[$normalized])) {
        return $fontFamilyMap[$normalized];
    }
    return "'" . addslashes($fontName) . "', 'Poppins', sans-serif";
};

$formatDimension = static function ($val): string {
    if ($val === '' || $val === null) {
        return '0';
    }
    if (is_numeric($val)) {
        $num = (float) $val;
        return (floor($num) == $num) ? (string) (int) $num : (string) round($num, 1);
    }
    return (string) $val;
};
?>

<link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Allura&family=Bebas+Neue&family=Caveat:wght@600&family=Cinzel:wght@600&family=Dancing+Script:wght@600&family=Lobster&family=Orbitron:wght@500;700&family=Playfair+Display:ital,wght@0,600;1,600&family=Sacramento&family=Satisfy&display=swap" rel="stylesheet">

<style>
<?php if (!empty($productFonts)): ?>
    <?php foreach ($productFonts as $fontItem):
        $uploadedFont = trim((string) ($fontItem['font_file'] ?? ''));
        $fName = trim((string) ($fontItem['font_name'] ?? ''));
        if ($uploadedFont !== '' && $fName !== ''):
            $fontUrl = filter_var($uploadedFont, FILTER_VALIDATE_URL) ? $uploadedFont : base_url(ltrim($uploadedFont, '/'));
    ?>
    @font-face {
        font-family: '<?= esc($fName, 'css') ?>';
        src: url('<?= esc($fontUrl, 'url') ?>');
        font-display: swap;
    }
    <?php endif; endforeach; ?>
<?php endif; ?>

    /* Strictly scoped to Product Custom Details Page only */
    .shop-single.neo-custom-shop-single {
        background: #000000 !important;
        color: #ffffff;
        padding: 44px 0 72px !important;
    }

    #neoCustomDetailRoot {
        color: #ffffff;
    }

    #neoCustomDetailRoot .neo-cust-preview-box {
        margin-top: 0;
        padding: 0;
        border: none;
        border-radius: 10px;
        background: #07070a;
        overflow: hidden;
        position: sticky;
        top: 132px;
        width: 100%;
    }

    #neoCustomDetailRoot #canvas {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        display: block;
        border-radius: 10px;
    }

    #neoCustomDetailRoot .neo-cust-title {
        font-family: 'Poppins', var(--montserrat), sans-serif;
        font-size: clamp(24px, 2.4vw, 30px);
        font-weight: 700;
        line-height: 1.2;
        color: #ffffff !important;
        margin: 0 0 6px;
    }

    #neoCustomDetailRoot .neo-cust-rating-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    #neoCustomDetailRoot .neo-cust-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        color: #f5b50a;
        font-size: 13px;
    }

    #neoCustomDetailRoot .neo-cust-review-text {
        color: #e2e8f0;
        font-size: 12.5px;
        font-weight: 600;
    }

    #neoCustomDetailRoot .neo-cust-price-row {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 16px;
    }

    #neoCustomDetailRoot .neo-cust-price {
        color: #16c74c !important;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0;
    }

    #neoCustomDetailRoot .neo-cust-compare-price {
        color: #94a3b8;
        font-size: 14px;
        text-decoration: line-through;
    }

    #neoCustomDetailRoot .neo-cust-field-block {
        margin-bottom: 18px;
    }

    #neoCustomDetailRoot .neo-cust-label-row {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
    }

    #neoCustomDetailRoot .neo-cust-label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: #ffffff;
        margin: 0 0 8px;
        letter-spacing: 0.1px;
    }

    #neoCustomDetailRoot .neo-cust-label-row .neo-cust-label {
        margin-bottom: 0;
    }

    #neoCustomDetailRoot .neo-info-help {
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: #ffffff;
        color: #000000;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: help;
        flex-shrink: 0;
    }

    #neoCustomDetailRoot .neo-cust-textarea {
        width: 100%;
        min-height: 82px;
        background: #000000;
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 7px;
        color: #ffffff;
        padding: 12px 14px;
        font-size: 15px;
        line-height: 1.4;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        resize: vertical;
        cursor: text;
    }

    #neoCustomDetailRoot .neo-cust-textarea::placeholder {
        color: rgba(255, 255, 255, 0.42);
    }

    #neoCustomDetailRoot .neo-cust-textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(147, 0, 245, 0.28);
    }

    /* Pick Your Font Scrollable Grid */
    #neoCustomDetailRoot .neo-fonts-scroll-box {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
        max-height: 238px;
        overflow-y: auto;
        padding-right: 8px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar {
        width: 3px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 4px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar-thumb {
        background: #84cc16;
        border-radius: 4px;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn {
        background: #000000;
        border: 1px solid rgba(255, 255, 255, 0.72);
        border-radius: 6px;
        min-height: 38px;
        padding: 6px 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #ffffff;
        overflow: hidden;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn label {
        margin: 0;
        cursor: pointer;
        width: 100%;
        color: inherit;
        font-size: 14px;
        line-height: 1.15;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn:hover {
        border-color: #c084fc;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn.active {
        background: var(--primary-color) !important;
        border-color: var(--primary-glow) !important;
        color: #ffffff !important;
        box-shadow: 0 0 14px rgba(147, 0, 245, 0.45);
    }

    /* Colour Swatches */
    #neoCustomDetailRoot .neo-color-swatches {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        margin-top: 2px;
    }

    #neoCustomDetailRoot .neo-color-swatch {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        border: 2px solid rgba(255, 255, 255, 0.28) !important;
        cursor: pointer;
        display: inline-block;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        position: relative;
        margin: 0;
    }

    #neoCustomDetailRoot .neo-color-swatch:hover {
        transform: scale(1.1);
    }

    #neoCustomDetailRoot .neo-color-swatch.active {
        border: 2.5px solid #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.3), 0 0 12px rgba(255, 255, 255, 0.45);
        transform: scale(1.12);
    }

    /* Size Selector 3-Column Card Grid */
    #neoCustomDetailRoot .neo-size-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card {
        background: #000000;
        border: 1px solid #ffffff;
        border-radius: 6px;
        padding: 0;
        margin: 0;
        overflow: hidden;
        cursor: pointer;
        transition: border-color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease;
        display: block;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card:hover {
        transform: translateY(-1px);
        border-color: #d8b4fe;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card.active {
        background: #000000;
        border-color: var(--primary-glow);
        box-shadow: 0 0 12px rgba(0, 229, 245, 0.35);
    }

    #neoCustomDetailRoot .neo-size-card-head {
        background: #ffffff;
        color: #000000;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        padding: 6px 8px;
        line-height: 1.2;
        transition: background 0.2s ease, color 0.2s ease;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card.active .neo-size-card-head {
        background: var(--primary-color);
        color: #ffffff;
    }

    #neoCustomDetailRoot .neo-size-card-row {
        text-align: center;
        padding: 6px 8px;
        font-size: 12px;
        font-weight: 500;
        color: #ffffff;
        border-top: 1px solid rgba(255, 255, 255, 0.38);
        line-height: 1.3;
    }

    /* Add Ons 2-Column Grid */
    #neoCustomDetailRoot .addOn-wrap.neo-addon-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 2px;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card {
        background: #000000;
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 6px;
        padding: 10px 30px 10px 12px;
        margin: 0;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
        min-height: 54px;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card:hover {
        border-color: #c084fc;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card.active {
        background: rgb(0 188 212 / 14%);
        border-color: var(--primary-color);
        color: #ffffff;
        box-shadow: 0 0 14px rgb(55 177 166 / 51%);
    }

    #neoCustomDetailRoot .neo-addon-radio {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        border: 1.5px solid #ffffff;
        margin-top: 2px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card.active .neo-addon-radio {
        border-color: var(--primary-glow);
        background: var(--primary-color);
        box-shadow: inset 0 0 0 3px #000000;
    }

    #neoCustomDetailRoot .neo-addon-body {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    #neoCustomDetailRoot .neo-addon-name {
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.3;
        margin: 0;
    }

    #neoCustomDetailRoot .neo-addon-price {
        color: #e2e8f0;
        font-size: 12px;
        font-weight: 600;
    }

    #neoCustomDetailRoot .neo-addon-info {
        position: absolute;
        right: 8px;
        bottom: 8px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--primary-color);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: none;
        padding: 0;
    }

    /* Bottom Preview Link, Quantity & Add to Cart */
    #neoCustomDetailRoot .neo-cust-bottom-bar {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    #neoCustomDetailRoot .neo-preview-link {
        display: inline-block;
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        text-decoration: underline;
        text-underline-offset: 3px;
        cursor: pointer;
        align-self: flex-start;
    }

    #neoCustomDetailRoot .neo-preview-link:hover {
        color: #c084fc;
    }

    #neoCustomDetailRoot .neo-cust-cta-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    #neoCustomDetailRoot .cart-quantity .quantity {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 8px;
        overflow: hidden;
        background: #0a0a0d;
    }

    #neoCustomDetailRoot .cart-quantity .quantity input[type="button"] {
        width: 40px;
        height: 44px;
        background: transparent;
        border: none;
        color: #ffffff;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
    }

    #neoCustomDetailRoot .cart-quantity .quantity input.qty {
        width: 46px;
        height: 44px;
        background: transparent;
        border: none;
        border-left: 1px solid rgba(255, 255, 255, 0.2);
        border-right: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
    }

    #neoCustomDetailRoot .neo-cust-add-btn {
        flex: 1 1 220px;
        min-height: 46px;
        border: none;
        border-radius: 8px;
        background: var(--primary-color);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 0 14px rgb(55 177 166 / 51%);
        margin-top: 0 !important;
    }

    #neoCustomDetailRoot .neo-cust-add-btn:hover {
        background: var(--primary-glow);
        box-shadow: 0 0 14px rgb(55 177 166 / 51%);
    }

    /* Tabs compatibility inside dark customizer page */
    .shop-single.neo-custom-shop-single .shop-singe-tab {
        margin-top: 48px;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-pills {
        border-color: rgba(255, 255, 255, 0.16);
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-link h4 {
        color: #94a3b8;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-link.active h4 {
        color: #ffffff;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .tab-content p {
        color: #cbd5e1;
    }

    /* Enlarged Preview Modal */
    .neo-preview-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(6px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .neo-preview-modal-backdrop.is-open {
        display: flex;
    }

    .neo-preview-modal-dialog {
        position: relative;
        max-width: 780px;
        width: 100%;
        background: #0a0a0f;
        border: 1px solid rgba(168, 85, 247, 0.5);
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75);
    }

    .neo-preview-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(0, 0, 0, 0.75);
        color: #ffffff;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .neo-preview-modal-img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        display: block;
    }

    @media (max-width: 991px) {
        #neoCustomDetailRoot .neo-cust-preview-box {
            position: relative;
            top: 0;
        }
    }

    @media (max-width: 575px) {
        .shop-single.neo-custom-shop-single {
            padding: 28px 0 56px !important;
        }

        #neoCustomDetailRoot .neo-fonts-scroll-box {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            max-height: 220px;
        }

        #neoCustomDetailRoot .neo-size-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        #neoCustomDetailRoot .neo-size-card-head {
            font-size: 12px;
            padding: 5px 4px;
        }

        #neoCustomDetailRoot .neo-size-card-row {
            font-size: 11px;
            padding: 5px 4px;
        }

        #neoCustomDetailRoot .addOn-wrap.neo-addon-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 375px) {
        #neoCustomDetailRoot .neo-size-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #neoCustomDetailRoot .neo-cust-cta-row {
            flex-direction: column;
            align-items: stretch;
        }

        #neoCustomDetailRoot .cart-quantity .quantity {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<div id="neoCustomDetailRoot" class="neo-custom-detail-root product-details-single">
    <div class="row g-4 g-xl-5 align-items-start">
        <!-- Left Column: Live Neon Preview Canvas -->
        <div class="col-lg-6">
            <div class="image img">
                <div class="preview-box neo-cust-preview-box">
                    <canvas id="canvas"
                            width="1200"
                            height="1000"
                            data-bg-image="<?= validImg($product['product_image']); ?>"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column: Custom Neon Configuration Panel -->
        <div class="col-lg-6">
            <div class="content">
                <h1 class="neo-cust-title"><?= esc($product['product_title'] ?? 'Customise Neon Sign'); ?></h1>

                <div class="neo-cust-rating-row">
                    <div class="neo-cust-stars" aria-label="5 out of 5 stars">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span class="neo-cust-review-text">(5.0)</span>
                </div>

                <div class="neo-cust-price-row">
                    <h2 class="neo-cust-price" id="productSellingPrice"><?= money_format_custom($pricedata['salesPrice']); ?></h2>
                    <?= ($pricedata['discountAmount'] > 0 ? '<span class="neo-cust-compare-price total_price" id="productPrice">' . money_format_custom($pricedata['price']) . '</span>' : ''); ?>
                </div>

                <form id="cartForm" method="POST" accept-charset="UTF-8" action="<?= site_url('cart/add') ?>">
                    <input type="hidden" name="product_id" value="<?= esc($product['id'] ?? ''); ?>">

                    <!-- 1. Type Your Text* -->
                    <div class="neo-cust-field-block">
                        <label for="typeofGrapgy" class="neo-cust-label">Type Your Text*</label>
                        <textarea class="typeofGrapgy neo-cust-textarea"
                                  id="typeofGrapgy"
                                  rows="2"
                                  name="text"
                                  placeholder="Type your custom text..."></textarea>
                    </div>

                    <!-- 2. Pick Your Font* -->
                    <?php if (!empty($productFonts)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Pick Your Font*</label>
                            <div class="neo-fonts-scroll-box">
                                <?php foreach ($productFonts as $fIdx => $font):
                                    $fontName = (string) ($font['font_name'] ?? '');
                                    $isDefaultFont = ((string) $defaultFontId !== '' ? ((string) $defaultFontId === (string) ($font['id'] ?? '')) : ($fIdx === 0));
                                    $cssFont = $resolveFontFamily($fontName);
                                ?>
                                    <div class="font-style neo-font-btn <?= $isDefaultFont ? 'active' : ''; ?>"
                                         data-font="<?= esc($fontName); ?>">
                                        <input type="radio"
                                               name="font_id"
                                               class="font_id fontRadio visually-hidden"
                                               data-font="<?= esc($fontName); ?>"
                                               data-css-font="<?= esc($cssFont); ?>"
                                               value="<?= esc($font['id'] ?? ''); ?>"
                                               <?= $isDefaultFont ? 'checked' : ''; ?>>
                                        <label style="font-family: <?= $cssFont; ?>;">
                                            <?= esc($fontName); ?>
                                            <span class="price d-none">
                                                <?= money_format_custom($font['base_price'] ?? 0); ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Select Your Colour* -->
                    <?php if (!empty($productColor)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Select Your Colour*</label>
                            <div class="color-wrap neo-color-swatches">
                                <?php foreach ($productColor as $cIdx => $color):
                                    $isDefaultColor = ($cIdx === 0);
                                ?>
                                    <label class="color_list_btn neo-color-swatch <?= $isDefaultColor ? 'active' : ''; ?>"
                                           style="background-color: <?= esc($color['color_code']); ?>;"
                                           data-color="<?= esc(strtolower((string) ($color['color_name'] ?? ''))); ?>"
                                           title="<?= esc($color['color_name'] ?? ''); ?>">
                                        <input type="radio"
                                               class="colorRadio visually-hidden"
                                               name="color_id"
                                               value="<?= esc($color['id']); ?>"
                                               data-color="<?= esc($color['color_code']); ?>"
                                               <?= $isDefaultColor ? 'checked' : ''; ?>>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 4. Select Size* -->
                    <?php if (!empty($productSize)): ?>
                        <div class="neo-cust-field-block">
                            <div class="neo-cust-label-row">
                                <label class="neo-cust-label">Select Size*</label>
                                <span class="neo-info-help"
                                      title="Sign width dynamically scales based on the length of your typed text."
                                      aria-label="Size info">?</span>
                            </div>
                            <div class="neo-size-grid">
                                <?php foreach ($productSize as $sIdx => $size):
                                    $isDefaultSize = ((string) $defaultSizeId !== '' ? ((string) $defaultSizeId === (string) ($size['id'] ?? '')) : ($sIdx === 0));
                                    $sizeLabel = !empty($size['size_name']) ? $size['size_name'] : ('Size ' . ($sIdx + 1));
                                    $wVal = $formatDimension($size['width'] ?? '');
                                    $hVal = $formatDimension($size['height'] ?? '');
                                ?>
                                    <div class="board-size-list sizeItem neo-size-card <?= $isDefaultSize ? 'active' : ''; ?>"
                                         data-width="<?= esc($size['width'] ?? ''); ?>"
                                         data-height="<?= esc($size['height'] ?? ''); ?>">
                                        <input class="sizeRadio visually-hidden"
                                               type="radio"
                                               name="size_id"
                                               value="<?= esc($size['id'] ?? ''); ?>"
                                               <?= $isDefaultSize ? 'checked' : ''; ?>>
                                        <div class="neo-size-card-head"><?= esc($sizeLabel); ?></div>
                                        <div class="neo-size-card-row">
                                            Width: <span class="sizeWidthVal"><?= esc($wVal); ?></span>&Prime;
                                        </div>
                                        <div class="neo-size-card-row">
                                            Height: <span class="sizeHeightVal"><?= esc($hVal); ?></span>&Prime;
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 5. Add Ons -->
                    <?php if (!empty($productAddon)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Add Ons</label>
                            <div class="d-grid addOn-wrap neo-addon-grid">
                                <?php foreach ($productAddon as $addon):
                                    $addonDesc = trim(strip_tags((string) ($addon['description'] ?? '')));
                                ?>
                                    <div class="board-size-list m-0 addonBox neo-addon-card" role="checkbox" tabindex="0">
                                        <span class="neo-addon-radio" aria-hidden="true"></span>
                                        <span class="neo-addon-body">
                                            <span class="neo-addon-name"><?= esc($addon['addon_name'] ?? ''); ?></span>
                                            <span class="neo-addon-price"><?= money_format_custom($addon['addon_price'] ?? 0); ?></span>
                                        </span>
                                        <?php if ($addonDesc !== ''): ?>
                                            <button type="button"
                                                    class="neo-addon-info js-addon-info-btn"
                                                    data-info="<?= esc($addonDesc); ?>"
                                                    title="<?= esc($addonDesc); ?>"
                                                    aria-label="Add-on details">i</button>
                                        <?php else: ?>
                                            <span class="neo-addon-info" aria-hidden="true">i</span>
                                        <?php endif; ?>
                                        <input type="checkbox"
                                               class="addonCheckbox visually-hidden"
                                               name="addon_ids[]"
                                               value="<?= esc($addon['id'] ?? ''); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 6. PREVIEW + Qty & Add to Cart -->
                    <div class="neo-cust-bottom-bar">
                        <a href="#canvas" class="neo-preview-link" id="neoPreviewFocusBtn">PREVIEW</a>

                        <div class="neo-cust-cta-row">
                            <div class="cart-quantity">
                                <div id="myform" class="quantity">
                                    <input type="button" value="-" class="qtyminus minus" aria-label="Decrease quantity">
                                    <input type="text" min="1" name="qty" value="1" class="qty" aria-label="Quantity">
                                    <input type="button" value="+" class="qtyplus plus" aria-label="Increase quantity">
                                </div>
                            </div>

                            <button type="submit" class="neo-cust-add-btn" id="cart-btn">
                                <i class="fa-solid fa-basket-shopping"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Enlarged Canvas Preview Lightbox Modal (triggered by PREVIEW link) -->
<div id="neoPreviewModal" class="neo-preview-modal-backdrop" role="dialog" aria-modal="true" aria-label="Neon Preview">
    <div class="neo-preview-modal-dialog">
        <button type="button" class="neo-preview-modal-close" id="neoPreviewModalClose" aria-label="Close Preview">&times;</button>
        <img id="neoPreviewModalImg" src="" alt="Neon Live Preview" class="neo-preview-modal-img">
    </div>
</div>
