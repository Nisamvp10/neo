<?php
namespace App\Services;
use App\Models\ProductManageModel;
use App\Models\ProductaddonModel;
use App\Models\ColoursModel;
use App\Models\SizechartModel;
use App\Models\ProductFontsModel;
class ProductService
{
    private $productManageModel;
    private $productAddonModel;
    private $productColorModel;
    private $productSizeModel;
    private $fontsModel;
    public function __construct() {
        $this->productManageModel = new ProductManageModel();
        $this->productAddonModel = new ProductaddonModel();
        $this->productColorModel = new ColoursModel();
        $this->productSizeModel = new SizechartModel();
        $this->fontsModel = new ProductFontsModel();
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
    public function calculateProductPrice($postData) {
       $productId = (int) ($postData['product_id'] ?? 0);
       if ($productId <= 0) {
           return false;
       }
       $productInfo = $this->getProductPrice($productId);
       if (!$productInfo) {
           return false;
       }

       $addonIds = (isset($postData['addon_ids']) && is_array($postData['addon_ids'])) ? array_filter($postData['addon_ids']) : [];
       $productSizeId = $postData['size_id'] ?? '';
       $productColorId = $postData['color_id'] ?? '';
       $quantity = max(1, (int) ($postData['qty'] ?? 1));
       $fontId = $postData['font_id'] ?? '';
       $text = (string) ($postData['text'] ?? '');

       $basePrice = (float) ($productInfo['price'] ?? 0);
       $offer = 0;
       $discountAmount = 0.0;

       if (!empty($productSizeId)) {
           $size = $this->productSize($productSizeId, $productId);
           if ($size) {
               $basePrice += (float) ($size['extra_price'] ?? 0);
           }
       }
       if (!empty($productColorId)) {
           $color = $this->productColor($productColorId, $productId);
           if ($color) {
               $basePrice += (float) ($color['extra_price'] ?? 0);
           }
       }
       if (!empty($addonIds)) {
           $addons = $this->productAddons($addonIds, $productId);
           if ($addons) {
               foreach ($addons as $addon) {
                   $basePrice += (float) ($addon['addon_price'] ?? 0);
               }
           }
       }

       // Font pricing + per-extra-letter surcharge
       if (!empty($fontId)) {
           $font = $this->productFont($fontId, $productId);
           if ($font) {
               $cleanText = preg_replace('/\s+/', '', trim($text));
               $textLen = strlen((string) $cleanText);
               $basePrice += (float) ($font['base_price'] ?? 0);
               $extraLetterPrice = (float) ($font['extra_letter_price'] ?? 0);
               if ($extraLetterPrice > 0 && $textLen > 1) {
                   $basePrice += $extraLetterPrice * ($textLen - 1);
               }
           }
       }

       if ($quantity > 1) {
           $basePrice *= $quantity;
       }

       $comparePrice = (float) ($productInfo['compare_price'] ?? 0);
       $offerType = (int) ($productInfo['price_offer_type'] ?? 0);

       if ($comparePrice > 0) {
           if ($offerType === 1) {
               // Flat discount
               $discountAmount = $comparePrice;
               $salesPrice = $basePrice - $discountAmount;
           } elseif ($offerType === 2) {
               // Percentage discount
               $discountAmount = ($basePrice / 100) * $comparePrice;
               $salesPrice = $basePrice - $discountAmount;
           } else {
               $salesPrice = $basePrice;
           }
       } else {
           $salesPrice = $basePrice;
       }

       $basePrice = round(max(0, $basePrice), 2);
       $discountAmount = round(max(0, $discountAmount), 2);
       $salesPrice = round(max(0, $salesPrice), 2);
       $unitPrice = round($salesPrice / $quantity, 2);

       return [
           'basePrice'      => $basePrice,
           'salesPrice'     => $salesPrice,
           'discountAmount' => $discountAmount,
           'unitPrice'      => $unitPrice,
           'offer'          => $offer
       ];
    }
}