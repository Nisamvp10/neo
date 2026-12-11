<?php
namespace App\Services;
use App\Models\ProductManageModel;
use App\Models\ProductaddonModel;
use App\Models\ColoursModel;
use App\Models\SizechartModel;
use App\Models\ProductFontsModel;
use App\Models\ProductVariantModel;
use App\Models\ProductInstallationModel;
use App\Libraries\ProductOfferPricing;
class ProductService
{
    private $productManageModel;
    private $productAddonModel;
    private $productColorModel;
    private $productSizeModel;
    private $fontsModel;
    private $productVariantModel;
    private $productInstallationModel;
    public function __construct() {
        ProductOfferPricing::ensureColumns();
        $this->productManageModel = new ProductManageModel();
        $this->productAddonModel = new ProductaddonModel();
        $this->productColorModel = new ColoursModel();
        $this->productSizeModel = new SizechartModel();
        $this->fontsModel = new ProductFontsModel();
        $this->productVariantModel = new ProductVariantModel();
        $this->productInstallationModel = new ProductInstallationModel();
    }
    private function getProductPrice($productId) {
        $productData = $this->productManageModel->where('id', $productId)->get()->getRowArray();
        return $productData;
    }
    private function productSize($sizeId, $productId = null){
        $builder = $this->productSizeModel->where('id', $sizeId);
        if (!empty($productId)) {
            $builder->where('product_id', $productId);
        }
        return $builder->get()->getRowArray();
    }
    public function productSizeByid($sizeId){
        $product = $this->productSizeModel->where('id', $sizeId)->get()->getRowArray();
        return $product;
    }
    private function productAddons($addonIds, $productId = null){
        if (empty($addonIds) || !is_array($addonIds)) {
            return [];
        }
        $builder = $this->productAddonModel->whereIn('id', $addonIds);
        if (!empty($productId)) {
            $builder->where('product_id', $productId);
        }
        return $builder->get()->getResultArray();
    }
    public function findAddon($addonId){
        $addon = $this->productAddonModel->where('id', $addonId)->get()->getRowArray();
        return $addon;
    }
    private function productColor($colorId, $productId = null){
        $builder = $this->productColorModel->where('id', $colorId);
        if (!empty($productId)) {
            $builder->where('product_id', $productId);
        }
        return $builder->get()->getRowArray();
    }
    public function productColorByIds($colorId){
        $color = $this->productColorModel->where('id', $colorId)->get()->getRowArray();
        return $color;
    }
    public function productFont($fontId, $productId = null){
        $builder = $this->fontsModel->where(['id' => $fontId]);
        if (!empty($productId)) {
            $builder->where('product_id', $productId);
        }
        return $builder->get()->getRowArray();
    }
    private function getmySizePrice($productId){
        $size = $this->productSizeModel->where('product_id', $productId)->orderBy('extra_price', 'ASC')->limit(1)->get()->getRowArray();
        return $size;
    }
    public function productVariantById($variantId, $productId = null) {
        if (empty($variantId)) {
            return null;
        }
        $builder = $this->productVariantModel->where('id', $variantId)->where('status', 1);
        if (!empty($productId)) {
            $builder->where('product_id', $productId);
        }
        return $builder->get()->getRowArray();
    }
    public function calculateProductPrice($postData) {
       $productId = (int) ($postData['product_id'] ?? 0);
       if ($productId <= 0) {
           return false;
       }
       $productInfo = $this->getProductPrice($productId);
       if (!$productInfo) {
           return false;
       }

       $variantId      = (int) ($postData['variant_id'] ?? 0);
       $variant        = $variantId > 0 ? $this->productVariantById($variantId, $productId) : null;
       $addonIds       = (isset($postData['addon_ids']) && is_array($postData['addon_ids'])) ? array_filter($postData['addon_ids']) : [];
       $productSizeId  = $postData['size_id'] ?? '';
       $productColorId = $postData['color_id'] ?? '';
       $quantity       = max(1, (int) ($postData['qty'] ?? 1));
       $fontId         = $postData['font_id'] ?? '';
       $text           = (string) ($postData['text'] ?? '');
       $includeInstall = !empty($postData['include_installation']);

       $optionsExtra = 0.0;
       $installCharge = 0.0;

       if (!empty($productSizeId)) {
           $size = $this->productSize($productSizeId, $productId);
           if ($size) {
               $optionsExtra += (float) ($size['extra_price'] ?? 0);
           }
       }
       if (!empty($productColorId)) {
           $color = $this->productColor($productColorId, $productId);
           if ($color) {
               $optionsExtra += (float) ($color['extra_price'] ?? 0);
           }
       }
       if (!empty($addonIds)) {
           $addons = $this->productAddons($addonIds, $productId);
           if ($addons) {
               foreach ($addons as $addon) {
                   $optionsExtra += (float) ($addon['addon_price'] ?? 0);
               }
           }
       }

       // Font pricing + per-extra-letter surcharge
       if (!empty($fontId)) {
           $font = $this->productFont($fontId, $productId);
           if ($font) {
               $cleanText = preg_replace('/\s+/', '', trim($text));
               $textLen = strlen((string) $cleanText);
               $optionsExtra += (float) ($font['base_price'] ?? 0);
               $extraLetterPrice = (float) ($font['extra_letter_price'] ?? 0);
               if ($extraLetterPrice > 0 && $textLen > 1) {
                   $optionsExtra += $extraLetterPrice * ($textLen - 1);
               }
           }
       }

       if ($includeInstall) {
           $inst = $this->productInstallationModel->getByProduct($productId);
           if ($inst && (int) ($inst['installation_required'] ?? 0) === 1) {
               $installCharge = round(max(0, (float) ($inst['installation_charges'] ?? 0)), 2);
           }
       }

       // Evaluate Offer (Variant overrides Product offer when selected)
       $targetEntity = $variant ?: $productInfo;
       $isLegacyUntouched = (!$variant && (!array_key_exists('offer_enabled', $productInfo) || $productInfo['offer_enabled'] === null));

       if ($isLegacyUntouched) {
           // Preserve exact legacy pricing math for untouched existing records
           $basePrice = (float) ($productInfo['price'] ?? 0) + $optionsExtra + $installCharge;
           if ($quantity > 1) {
               $basePrice *= $quantity;
           }
           $comparePrice = (float) ($productInfo['compare_price'] ?? 0);
           $offerType    = (int) ($productInfo['price_offer_type'] ?? 0);
           $discountAmount = 0.0;
           if ($comparePrice > 0) {
               if ($offerType === 1) {
                   $discountAmount = $comparePrice;
                   $salesPrice = $basePrice - $discountAmount;
               } elseif ($offerType === 2) {
                   $discountAmount = ($basePrice / 100) * $comparePrice;
                   $salesPrice = $basePrice - $discountAmount;
               } else {
                   $salesPrice = $basePrice;
               }
           } else {
               $salesPrice = $basePrice;
           }
           $regularUnit = round(max(0, ($basePrice / $quantity)), 2);
           $unitPrice   = round(max(0, ($salesPrice / $quantity)), 2);
           $discPct     = $regularUnit > 0 ? round((max(0, $regularUnit - $unitPrice) / $regularUnit) * 100, 2) : 0.00;
           $hasOffer    = ($unitPrice < $regularUnit);

           return [
               'basePrice'          => round(max(0, $basePrice), 2),
               'salesPrice'         => round(max(0, $salesPrice), 2),
               'discountAmount'     => round(max(0, $discountAmount), 2),
               'discountPercentage' => $discPct,
               'hasOffer'           => $hasOffer,
               'unitPrice'          => $unitPrice,
               'regularUnitPrice'   => $regularUnit,
               'offerUnitPrice'     => $unitPrice,
               'variantId'          => null,
               'variantName'        => null,
               'installationCharge' => $installCharge,
               'offer'              => 0
           ];
       }

       $eval            = ProductOfferPricing::evaluate($targetEntity);
       $regularUnit     = round(max(0, $eval['regular_price'] + $optionsExtra + $installCharge), 2);
       // For Customized Products with percentage discount, apply discount percentage to updated basic price (basic + customization charges)
       if ((int) ($productInfo['product_type'] ?? 1) !== 1 && !$variant && $eval['has_active_offer'] && $eval['offer_type'] === 'percentage') {
           $customizableBase = round(max(0, $eval['regular_price'] + $optionsExtra), 2);
           $discOnUpdated    = round(($customizableBase * $eval['discount_percentage']) / 100, 2);
           $sellingUnit      = round(max(0, $customizableBase - $discOnUpdated + $installCharge), 2);
       } else {
           $sellingUnit = round(max(0, $eval['selling_price'] + $optionsExtra + $installCharge), 2);
       }
       $discountPerUnit = round(max(0, $regularUnit - $sellingUnit), 2);

       $basePrice      = round($regularUnit * $quantity, 2);
       $salesPrice     = round($sellingUnit * $quantity, 2);
       $discountAmount = round($discountPerUnit * $quantity, 2);

       return [
           'basePrice'          => $basePrice,
           'salesPrice'         => $salesPrice,
           'discountAmount'     => $discountAmount,
           'discountPercentage' => $eval['discount_percentage'],
           'hasOffer'           => $eval['has_active_offer'],
           'unitPrice'          => $sellingUnit,
           'regularUnitPrice'   => $regularUnit,
           'offerUnitPrice'     => $sellingUnit,
           'variantId'          => $variant ? (int) $variant['id'] : null,
           'variantName'        => $variant ? ($variant['variant_name'] ?? '') : null,
           'installationCharge' => $installCharge,
           'offer'              => $eval['has_active_offer'] ? 1 : 0
       ];
    }
}