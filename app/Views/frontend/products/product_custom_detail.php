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

// Decorative fonts are loaded strictly for the live neon-sign text customizer preview (.neo-font-btn & #canvas)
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
    return "'" . addslashes($fontName) . "', sans-serif";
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

<link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Allura&family=Bebas+Neue&family=Caveat:wght@600&family=Cinzel:wght@600&family=Dancing+Script:wght@600&family=Great+Vibes&family=Lobster&family=Orbitron:wght@500;700&family=Pacifico&family=Playfair+Display:ital,wght@0,600;1,600&family=Sacramento&family=Satisfy&display=swap" rel="stylesheet">

<style>
    @font-face {
        font-family: 'Delight';
        src: url('<?= base_url('public/assets/template/assets/fonts/Delight.ttf'); ?>') format('truetype');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }
    @font-face {
        font-family: 'Passionate';
        src: url('<?= base_url('public/assets/template/assets/fonts/Passionate.woff2'); ?>') format('woff2'),
             url('<?= base_url('public/assets/template/assets/fonts/Passionate.woff'); ?>') format('woff'),
             url('<?= base_url('public/assets/template/assets/fonts/Passionate.ttf'); ?>') format('truetype');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }
<?php if (!empty($productFonts)): ?>
    <?php foreach ($productFonts as $fontItem):
        $uploadedFont = trim((string) ($fontItem['font_file'] ?? ''));
        $fName = trim((string) ($fontItem['font_name'] ?? ''));
        if ($uploadedFont !== '' && $fName !== ''):
            $fontUrl = filter_var($uploadedFont, FILTER_VALIDATE_URL) ? $uploadedFont : base_url(ltrim($uploadedFont, '/'));
            $safeFontFamily = str_replace(["'", '"', "\\", "\r", "\n"], '', $fName);
            $safeFontUrl = str_replace(["'", '"', "\\", "(", ")", "\r", "\n", " "], ['', '', '', '', '', '', '', '%20'], $fontUrl);
            $cssFormat = \App\Models\FontsModel::detectCssFormat($uploadedFont);
    ?>
    @font-face {
        font-family: '<?= $safeFontFamily ?>';
        src: url('<?= $safeFontUrl ?>') format('<?= esc($cssFormat) ?>');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }
    <?php endif; endforeach; ?>
<?php endif; ?>

    /* Product Custom Details Page — Neon Stories Color Palette + Reference Hierarchy */
    .shop-single.neo-custom-shop-single {
        background: #05080D !important;
        color: #FFFFFF;
        padding: 48px 0 70px !important;
        font-family: var(--font-body);
    }

    [data-theme="light"] .shop-single.neo-custom-shop-single {
        background: #F1F5F9 !important;
        color: #05080D;
    }

    #neoCustomDetailRoot {
        font-family: var(--font-body);
        font-size: 15px;
        line-height: 22.4px;
        font-weight: 400;
        color: #FFFFFF;
    }

    [data-theme="light"] #neoCustomDetailRoot {
        color: #05080D;
    }

    /* Live Preview Card (Dark backdrop preserved for glowing neon sign visibility) */
    #neoCustomDetailRoot .neo-cust-preview-box {
        margin-top: 0;
        padding: 0;
        border: 1px solid #334155;
        border-radius: 16px;
        background: #05080D;
        overflow: hidden;
        position: sticky;
        top: 132px;
        width: 100%;
        box-shadow: 0 12px 32px rgba(5, 8, 13, 0.35);
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-preview-box {
        border-color: #CBD5E1;
        box-shadow: 0 12px 32px rgba(5, 8, 13, 0.12);
    }

    #neoCustomDetailRoot #canvas {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        display: block;
        border-radius: 16px;
    }

    /* Typography Hierarchy */
    #neoCustomDetailRoot .neo-cust-title {
        font-family: var(--font-heading);
        font-size: clamp(28px, 2.8vw, 32px);
        line-height: 36px;
        font-weight: 700;
        color: #FFFFFF !important;
        margin: 0 0 12px;
        text-transform: none;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-title {
        color: #05080D !important;
    }

    /* Trust Signals & Rating Strip near Title */
    #neoCustomDetailRoot .neo-cust-trust-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    #neoCustomDetailRoot .neo-cust-rating-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    #neoCustomDetailRoot .neo-cust-stars {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        color: #f5b50a;
        font-size: 13px;
    }

    #neoCustomDetailRoot .neo-cust-review-text {
        color: #94A3B8;
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
    }

    #neoCustomDetailRoot .neo-trust-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 4px;
        background: rgba(12, 159, 159, 0.14);
        border: 1px solid rgba(55, 177, 166, 0.45);
        color: #1CE8E8;
        font-size: 12px;
        line-height: 16px;
        font-weight: 500;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-trust-badge {
        background: rgba(12, 159, 159, 0.1);
        color: #0C9F9F;
        border-color: rgba(12, 159, 159, 0.35);
    }

    /* Price Block */
    #neoCustomDetailRoot .neo-cust-price-row {
        display: flex;
        align-items: baseline;
        gap: 12px;
        margin-bottom: 24px;
    }

    #neoCustomDetailRoot .neo-cust-price {
        font-family: var(--font-heading);
        color: #37B1A6 !important;
        font-size: 24px;
        line-height: 28px;
        font-weight: 700;
        margin: 0;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-price {
        color: #0C9F9F !important;
    }

    #neoCustomDetailRoot .neo-cust-compare-price {
        color: #94A3B8;
        font-size: 15px;
        line-height: 22.4px;
        font-weight: 400;
        text-decoration: line-through;
    }

    /* Spacing & Field Groups (Base 4px: 12 / 15 / 20 / 24) */
    #neoCustomDetailRoot .neo-cust-field-block {
        margin-bottom: 24px;
    }

    #neoCustomDetailRoot .neo-cust-label-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    #neoCustomDetailRoot .neo-cust-label {
        display: block;
        font-family: var(--font-body);
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
        color: #FFFFFF;
        margin: 0 0 12px;
        text-transform: none;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-label {
        color: #05080D;
    }

    #neoCustomDetailRoot .neo-cust-label-row .neo-cust-label {
        margin-bottom: 0;
    }

    #neoCustomDetailRoot .neo-info-help {
        width: 18px;
        height: 18px;
        border-radius: 99px;
        background: #334155;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: help;
        flex-shrink: 0;
        transition: all 0.25s ease-in-out;
    }

    #neoCustomDetailRoot .neo-info-help:hover {
        background: #0C9F9F;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-info-help {
        background: #CBD5E1;
        color: #05080D;
    }

    /* Custom Text Input */
    #neoCustomDetailRoot .neo-cust-textarea {
        width: 100%;
        min-height: 84px;
        background: rgba(15, 20, 30, 0.72);
        border: 1px solid #334155;
        border-radius: 12px;
        color: #FFFFFF;
        padding: 15px 16px;
        font-family: var(--font-body);
        font-size: 15px;
        line-height: 22.4px;
        font-weight: 400;
        outline: none;
        transition: all 0.25s ease-in-out;
        resize: vertical;
        cursor: text;
    }

    #neoCustomDetailRoot .neo-cust-textarea::placeholder {
        color: #94A3B8;
    }

    #neoCustomDetailRoot .neo-cust-textarea:focus {
        border-color: #1CE8E8;
        box-shadow: 0 0 18px rgba(28, 232, 232, 0.35);
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-textarea {
        background: #FFFFFF;
        border-color: #CBD5E1;
        color: #05080D;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-textarea:focus {
        border-color: #0C9F9F;
        box-shadow: 0 0 14px rgba(12, 159, 159, 0.25);
    }

    /* Pick Your Font Scrollable Grid (Decorative fonts kept strictly inside preview tiles) */
    #neoCustomDetailRoot .neo-fonts-scroll-box {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        max-height: 244px;
        overflow-y: auto;
        padding-right: 8px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar {
        width: 4px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar-track {
        background: #334155;
        border-radius: 4px;
    }

    #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar-thumb {
        background: #0BABAB;
        border-radius: 4px;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-fonts-scroll-box::-webkit-scrollbar-track {
        background: #E2E8F0;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn {
        background: #05080D;
        border: 1px solid #334155;
        border-radius: 12px;
        min-height: 44px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        color: #FFFFFF;
        overflow: hidden;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn label {
        margin: 0;
        cursor: pointer;
        width: 100%;
        color: inherit;
        font-size: 15px;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn:hover {
        border-color: #37B1A6;
    }

    #neoCustomDetailRoot .font-style.neo-font-btn.active {
        background: #0C9F9F !important;
        border-color: #1CE8E8 !important;
        color: #FFFFFF !important;
        box-shadow: 0 0 16px rgba(28, 232, 232, 0.35);
    }

    [data-theme="light"] #neoCustomDetailRoot .font-style.neo-font-btn {
        background: #FFFFFF;
        border-color: #CBD5E1;
        color: #05080D;
    }

    [data-theme="light"] #neoCustomDetailRoot .font-style.neo-font-btn:hover {
        border-color: #0C9F9F;
    }

    /* Colour Swatches */
    #neoCustomDetailRoot .neo-color-swatches {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 4px;
    }

    #neoCustomDetailRoot .neo-color-swatch {
        width: 30px !important;
        height: 30px !important;
        border-radius: 99px !important;
        border: 2px solid #334155 !important;
        cursor: pointer;
        display: inline-block;
        transition: all 0.25s ease-in-out;
        position: relative;
        margin: 0;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-color-swatch {
        border-color: #CBD5E1 !important;
    }

    #neoCustomDetailRoot .neo-color-swatch:hover {
        transform: scale(1.08);
        border-color: #37B1A6 !important;
    }

    #neoCustomDetailRoot .neo-color-swatch.active {
        border: 2.5px solid #FFFFFF !important;
        box-shadow: 0 0 0 2px #0C9F9F, 0 0 14px rgba(28, 232, 232, 0.35);
        transform: scale(1.1);
    }

    /* Size Selector 3-Column Card Grid */
    #neoCustomDetailRoot .neo-size-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card {
        background: #05080D;
        border: 1px solid #334155;
        border-radius: 12px;
        padding: 0;
        margin: 0;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        display: block;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card:hover {
        border-color: #37B1A6;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card.active {
        background: #05080D;
        border-color: #1CE8E8;
        box-shadow: 0 0 16px rgba(28, 232, 232, 0.35);
    }

    #neoCustomDetailRoot .neo-size-card-head {
        background: rgba(255, 255, 255, 0.94);
        color: #05080D;
        text-align: center;
        font-family: var(--font-body);
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 600;
        padding: 8px 10px;
        transition: all 0.25s ease-in-out;
        text-transform: none;
    }

    #neoCustomDetailRoot .board-size-list.neo-size-card.active .neo-size-card-head {
        background: #0C9F9F;
        color: #FFFFFF;
    }

    #neoCustomDetailRoot .neo-size-card-row {
        text-align: center;
        padding: 8px 10px;
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
        color: #FFFFFF;
        border-top: 1px solid #334155;
    }

    [data-theme="light"] #neoCustomDetailRoot .board-size-list.neo-size-card {
        background: #FFFFFF;
        border-color: #CBD5E1;
    }

    [data-theme="light"] #neoCustomDetailRoot .board-size-list.neo-size-card.active {
        background: #FFFFFF;
        border-color: #0C9F9F;
        box-shadow: 0 0 16px rgba(28, 232, 232, 0.35);
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-size-card-head {
        background: #E2E8F0;
        color: #05080D;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-size-card-row {
        color: #05080D;
        border-top-color: #E2E8F0;
    }

    /* Add-ons 2-Column Card Grid */
    #neoCustomDetailRoot .addOn-wrap.neo-addon-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 4px;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card {
        background: #05080D;
        border: 1px solid #334155;
        border-radius: 12px;
        padding: 12px 34px 12px 15px;
        margin: 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        position: relative;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        min-height: 58px;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card:hover {
        border-color: #37B1A6;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card.active {
        background: rgba(12, 159, 159, 0.14);
        border-color: #1CE8E8;
        color: #FFFFFF;
        box-shadow: 0 0 16px rgba(55, 177, 166, 0.51);
    }

    [data-theme="light"] #neoCustomDetailRoot .board-size-list.neo-addon-card {
        background: #FFFFFF;
        border-color: #CBD5E1;
    }

    [data-theme="light"] #neoCustomDetailRoot .board-size-list.neo-addon-card.active {
        background: rgba(12, 159, 159, 0.08);
        border-color: #0C9F9F;
        color: #05080D;
    }

    #neoCustomDetailRoot .neo-addon-radio {
        width: 16px;
        height: 16px;
        border-radius: 99px;
        border: 1.5px solid #94A3B8;
        margin-top: 2px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease-in-out;
    }

    #neoCustomDetailRoot .board-size-list.neo-addon-card.active .neo-addon-radio {
        border-color: #1CE8E8;
        background: #0C9F9F;
        box-shadow: inset 0 0 0 3px #05080D;
    }

    [data-theme="light"] #neoCustomDetailRoot .board-size-list.neo-addon-card.active .neo-addon-radio {
        border-color: #0C9F9F;
        box-shadow: inset 0 0 0 3px #FFFFFF;
    }

    #neoCustomDetailRoot .neo-addon-body {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    #neoCustomDetailRoot .neo-addon-name {
        color: #FFFFFF;
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
        margin: 0;
    }

    #neoCustomDetailRoot .neo-addon-price {
        color: #94A3B8;
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 600;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-addon-name {
        color: #05080D;
    }

    #neoCustomDetailRoot .neo-addon-info {
        position: absolute;
        right: 10px;
        bottom: 10px;
        width: 18px;
        height: 18px;
        border-radius: 99px;
        background: #0C9F9F;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: none;
        padding: 0;
        transition: all 0.25s ease-in-out;
    }

    /* Bottom Action Row: Secondary text link + ONE Primary Teal CTA + Trust Strip */
    #neoCustomDetailRoot .neo-cust-bottom-bar {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    #neoCustomDetailRoot .neo-preview-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #94A3B8;
        font-family: var(--font-body);
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 4px;
        cursor: pointer;
        align-self: flex-start;
        transition: all 0.25s ease-in-out;
        text-transform: none;
    }

    #neoCustomDetailRoot .neo-preview-link:hover {
        color: #1CE8E8;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-preview-link:hover {
        color: #0C9F9F;
    }

    #neoCustomDetailRoot .neo-cust-cta-row {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    #neoCustomDetailRoot .cart-quantity {
        padding-right: 0;
    }

    #neoCustomDetailRoot .cart-quantity .quantity {
        display: inline-flex;
        align-items: center;
        border: 1px solid #334155;
        border-radius: 99px;
        overflow: hidden;
        background: #05080D;
        height: 48px;
    }

    #neoCustomDetailRoot .cart-quantity .quantity input[type="button"] {
        width: 42px;
        height: 48px;
        background: transparent;
        border: none;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
    }

    #neoCustomDetailRoot .cart-quantity .quantity input[type="button"]:hover {
        color: #1CE8E8;
    }

    #neoCustomDetailRoot .cart-quantity .quantity input.qty {
        width: 44px;
        height: 48px;
        background: transparent;
        border: none;
        border-left: 1px solid #334155;
        border-right: 1px solid #334155;
        color: #FFFFFF;
        text-align: center;
        font-size: 15px;
        font-weight: 600;
        border-radius: 0;
    }

    [data-theme="light"] #neoCustomDetailRoot .cart-quantity .quantity {
        background: #FFFFFF;
        border-color: #CBD5E1;
    }

    [data-theme="light"] #neoCustomDetailRoot .cart-quantity .quantity input[type="button"],
    [data-theme="light"] #neoCustomDetailRoot .cart-quantity .quantity input.qty {
        color: #05080D;
        border-color: #E2E8F0;
    }

    /* Single Dominant Primary CTA */
    #neoCustomDetailRoot .neo-cust-add-btn {
        flex: 1 1 240px;
        min-height: 48px;
        padding: 12px 24px;
        border: none;
        border-radius: 99px;
        background: #0C9F9F;
        color: #FFFFFF;
        font-family: var(--font-body);
        font-size: 15px;
        line-height: 22.4px;
        font-weight: 600;
        text-transform: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        box-shadow: 0 6px 20px rgba(55, 177, 166, 0.51);
        margin-top: 0 !important;
    }

    #neoCustomDetailRoot .neo-cust-add-btn:hover {
        background: #0BABAB;
        box-shadow: 0 0 18px rgba(28, 232, 232, 0.35);
    }

    /* Trust Signals Bar Below CTA */
    #neoCustomDetailRoot .neo-cust-trust-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 8px;
        padding-top: 20px;
        border-top: 1px solid #334155;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-cust-trust-grid {
        border-top-color: #E2E8F0;
    }

    #neoCustomDetailRoot .neo-trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid #334155;
        background: rgba(15, 20, 30, 0.5);
        font-size: 13px;
        line-height: 19.6px;
        font-weight: 500;
        color: #CBD5E1;
    }

    #neoCustomDetailRoot .neo-trust-item i {
        color: #37B1A6;
        font-size: 14px;
        flex-shrink: 0;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-trust-item {
        background: #FFFFFF;
        border-color: #E2E8F0;
        color: #05080D;
    }

    [data-theme="light"] #neoCustomDetailRoot .neo-trust-item i {
        color: #0C9F9F;
    }

    /* Tabs compatibility inside customizer page */
    .shop-single.neo-custom-shop-single .shop-singe-tab {
        margin-top: 48px;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-pills {
        border-color: #334155;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-link h4 {
        color: #94A3B8;
        font-family: var(--font-heading);
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .nav-link.active h4 {
        color: #1CE8E8;
    }

    .shop-single.neo-custom-shop-single .shop-singe-tab .tab-content p {
        color: #CBD5E1;
        font-size: 15px;
        line-height: 22.4px;
    }

    [data-theme="light"] .shop-single.neo-custom-shop-single .shop-singe-tab .nav-pills {
        border-color: #CBD5E1;
    }

    [data-theme="light"] .shop-single.neo-custom-shop-single .shop-singe-tab .nav-link.active h4 {
        color: #0C9F9F;
    }

    [data-theme="light"] .shop-single.neo-custom-shop-single .shop-singe-tab .tab-content p {
        color: #334155;
    }

    /* Enlarged Preview Modal */
    .neo-preview-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(5, 8, 13, 0.85);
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
        background: #05080D;
        border: 1px solid #37B1A6;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 0 18px rgba(28, 232, 232, 0.35);
    }

    .neo-preview-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 38px;
        height: 38px;
        border-radius: 99px;
        border: 1px solid #334155;
        background: rgba(5, 8, 13, 0.85);
        color: #FFFFFF;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease-in-out;
    }

    .neo-preview-modal-close:hover {
        border-color: #1CE8E8;
        color: #1CE8E8;
    }

    .neo-preview-modal-img {
        width: 100%;
        height: auto;
        border-radius: 12px;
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
            padding: 32px 0 48px !important;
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
            padding: 6px 4px;
        }

        #neoCustomDetailRoot .neo-size-card-row {
            font-size: 12px;
            padding: 6px 4px;
        }

        #neoCustomDetailRoot .addOn-wrap.neo-addon-grid,
        #neoCustomDetailRoot .neo-cust-trust-grid {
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
                <h1 class="neo-cust-title"><?= esc($product['product_title'] ?? 'Customise neon sign'); ?></h1>

                <!-- Trust Signals Near Product Title -->
                <div class="neo-cust-trust-top">
                    <div class="neo-cust-rating-row">
                        <div class="neo-cust-stars" aria-label="5 out of 5 stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <span class="neo-cust-review-text">(5.0 Verified reviews)</span>
                    </div>
                    <span class="neo-trust-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>1 year warranty</span>
                    </span>
                    <span class="neo-trust-badge">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Free shipping over ₹1,500</span>
                    </span>
                </div>

                <div class="neo-cust-price-row">
                    <h2 class="neo-cust-price" id="productSellingPrice"><?= money_format_custom($pricedata['salesPrice']); ?></h2>
                    <?= ($pricedata['discountAmount'] > 0 ? '<span class="neo-cust-compare-price total_price" id="productPrice">' . money_format_custom($pricedata['price']) . '</span>' : ''); ?>
                </div>

                <form id="cartForm" method="POST" accept-charset="UTF-8" action="<?= site_url('cart/add') ?>">
                    <input type="hidden" name="product_id" value="<?= esc($product['id'] ?? ''); ?>">

                    <!-- 1. Type your text* -->
                    <div class="neo-cust-field-block">
                        <label for="typeofGrapgy" class="neo-cust-label">Type your text*</label>
                        <textarea class="typeofGrapgy neo-cust-textarea"
                                  id="typeofGrapgy"
                                  rows="2"
                                  name="text"
                                  placeholder="Type your custom neon text..."></textarea>
                    </div>

                    <!-- 2. Pick your font* (Decorative font families scoped only inside live preview options) -->
                    <?php if (!empty($productFonts)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Pick your font*</label>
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

                    <!-- 3. Select your colour* -->
                    <?php if (!empty($productColor)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Select your colour*</label>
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

                    <!-- 4. Select size* -->
                    <?php if (!empty($productSize)): ?>
                        <div class="neo-cust-field-block">
                            <div class="neo-cust-label-row">
                                <label class="neo-cust-label">Select size*</label>
                                <span class="neo-info-help"
                                      title="Sign width dynamically scales based on the length of your typed text."
                                      aria-label="Size guide">?</span>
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

                    <!-- 5. Add ons -->
                    <?php if (!empty($productAddon)): ?>
                        <div class="neo-cust-field-block">
                            <label class="neo-cust-label">Add ons</label>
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

                    <!-- 6. Understated Preview Link + One Dominant Primary CTA -->
                    <div class="neo-cust-bottom-bar">
                        <a href="#canvas" class="neo-preview-link" id="neoPreviewFocusBtn">
                            <i class="fa-regular fa-eye"></i>
                            <span>View full preview</span>
                        </a>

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
                                <span>Add to cart</span>
                            </button>
                        </div>

                        <!-- Bottom Trust & Assurance Grid -->
                        <div class="neo-cust-trust-grid">
                            <div class="neo-trust-item">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>1-year warranty</span>
                            </div>
                            <div class="neo-trust-item">
                                <i class="fa-solid fa-box-open"></i>
                                <span>Safe insured shipping</span>
                            </div>
                            <div class="neo-trust-item">
                                <i class="fa-solid fa-bolt"></i>
                                <span>Low power LED</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Enlarged Canvas Preview Lightbox Modal (triggered by View full preview) -->
<div id="neoPreviewModal" class="neo-preview-modal-backdrop" role="dialog" aria-modal="true" aria-label="Neon Preview">
    <div class="neo-preview-modal-dialog">
        <button type="button" class="neo-preview-modal-close" id="neoPreviewModalClose" aria-label="Close preview">&times;</button>
        <img id="neoPreviewModalImg" src="" alt="Neon live preview" class="neo-preview-modal-img">
    </div>
</div>
