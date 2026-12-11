<?php
use App\Models\ProductManageModel;
use App\Models\CategoryModel;
use App\Models\SizechartModel;
use App\Models\ProductFontsModel;
if(!function_exists('getCollections')){
    function getCollections($slug = 'all',$search=''){
        $productManageModel = new ProductManageModel();
        $categoryModel = new CategoryModel();
        if($slug == "all"){
            $db = \Config\Database::connect();
            $builder = $db->table('product_management as pm');

            $builder->select('
                pm.id,
                pm.product_id,
                pm.product_title,
                pm.category_id,
                pm.price,
                pm.slug,
                pm.compare_price,
                pm.product_image,
                pm.product_status,
                pm.product_type,
                pm.seo_title,
                pm.seo_description,
                pm.short_description,
                pm.description,
                pm.price_offer_type,
                pm.premium_product,
                pm.featured_product,
                pm.created_at,
                pm.updated_at,

                c.category as category,

                ps.size_name,
                ps.width,
                ps.height,
                ps.extra_price as extra_price,
                ps.multiplier,

                pf.font_name,
                pf.base_price as font_price,

                pc.color_name,
                pc.extra_price as color_price
            ');

            $builder->join('categories as c', 'c.id = pm.category_id', 'left');

            // JOIN LOWEST PRICE SIZE
            $builder->join(
                '(SELECT product_id, MIN(extra_price) as min_price 
                FROM product_sizes 
                GROUP BY product_id) as lowest_size',
                'lowest_size.product_id = pm.id',
                'left'
            );
            $builder->join(
                'product_sizes as ps',
                'ps.product_id = pm.id 
                AND ps.extra_price = lowest_size.min_price',
                'left'
            );

            // JOIN LOWEST PRICE FONT
            $builder->join(
                '(SELECT product_id, MIN(base_price) as min_font_price 
                FROM product_fonts 
                GROUP BY product_id) as lowest_font',
                'lowest_font.product_id = pm.id',
                'left'
            );
            $builder->join(
                'product_fonts as pf',
                'pf.product_id = pm.id 
                AND pf.base_price = lowest_font.min_font_price',
                'left'
            );

            // JOIN LOWEST PRICE COLOR
            $builder->join(
                '(SELECT product_id, MIN(extra_price) as min_color_price 
                FROM product_colors 
                GROUP BY product_id) as lowest_color',
                'lowest_color.product_id = pm.id',
                'left'
            );
            $builder->join(
                'product_colors as pc',
                'pc.product_id = pm.id 
                AND pc.extra_price = lowest_color.min_color_price',
                'left'
            );

               if(!empty($search)){
               $builder->groupStart()
                    ->like('pm.product_title', $search)
                    ->orLike('pm.description', $search) // add more columns as needed
                    ->orLike('c.category', $search)
                ->groupEnd();
            }

            $builder->where('pm.product_status', 1);
            $builder->groupBy('pm.id');
           return  $builder->get()->getResult();
        }

        $category = $productManageModel->getproductBycategory($slug);
        return $category;
    }
}

if (!function_exists('lowPrizesizeItem')) {
    function lowPrizesizeItem($productId) {
        if ($productId) {
            $sizeChartModel = new SizechartModel();
            $defaultSize = $sizeChartModel->where('product_id', $productId)
                ->orderBy('extra_price', 'ASC')
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
            if (!empty($defaultSize) && (float) ($defaultSize['extra_price'] ?? 0) == 0.0) {
                $defaultSize = $sizeChartModel->where('product_id', $productId)
                    ->orderBy('id', 'ASC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
            }
            return $defaultSize ?: null;
        }
        return null;
    }
}

if (!function_exists('getLowpriceFont')) {
    function getLowpriceFont($productId) {
        if ($productId) {
            $productFontsModel = new ProductFontsModel();
            $defaultFont = $productFontsModel->where('product_id', $productId)
                ->orderBy('base_price', 'ASC')
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
            return $defaultFont ?: null;
        }
        return null;
    }
}


if(!function_exists('GetProductList')){ 
    function getProductList($type = 'featured', $limit = 12){
        $productManageModel = new ProductManageModel();
        if($type == 'latest'){
            return $productManageModel->where(['latest_product' => 1,'product_status' => 1])->orderBy('id','DESC')->limit($limit)->get()->getResult();
        }elseif($type == 'featured'){
            return $productManageModel->where(['featured_product' => 1,'product_status' => 1])->orderBy('id','DESC')->limit($limit)->get()->getResult();
        }elseif($type == 'premium'){
            return $productManageModel->where(['premium_product' => 1,'product_status' => 1])->orderBy('id','DESC')->limit($limit)->get()->getResult();
        }
        return false; //$productManageModel->where($limit);
    }
}

if (!function_exists('findProductPrice')) {
    function findProductPrice($productId) {
        \App\Libraries\ProductOfferPricing::ensureColumns();
        $productManageModel = new ProductManageModel();
        $product = $productManageModel->find($productId);
        if (!$product) {
            return [
                "price"              => 0,
                "salesPrice"         => 0,
                "discountAmount"     => 0,
                "discountPercentage" => 0,
                "hasOffer"           => false,
                "offSymbol"          => ''
            ];
        }

        $variantModel = new \App\Models\ProductVariantModel();
        $firstVariant = $variantModel->where(['product_id' => $productId, 'status' => 1])
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->first();

        $optionsExtra = 0.0;
        $defaultSize = lowPrizesizeItem($productId);
        if (!empty($defaultSize)) {
            $optionsExtra += (float) ($defaultSize['extra_price'] ?? 0);
        }

        // For custom products, include default font & lowest color price to match initial UI selection
        if ((int) ($product['product_type'] ?? 1) !== 1) {
            $defaultFont = getLowpriceFont($productId);
            if (!empty($defaultFont)) {
                $optionsExtra += (float) ($defaultFont['base_price'] ?? 0);
            }
            $db = \Config\Database::connect();
            $defaultColor = $db->table('product_colors')
                ->where('product_id', $productId)
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
            if (!empty($defaultColor)) {
                $optionsExtra += (float) ($defaultColor['extra_price'] ?? 0);
            }
        }

        if ($firstVariant) {
            $eval = \App\Libraries\ProductOfferPricing::evaluate($firstVariant);
            $regularPrice = round(max(0, $eval['regular_price'] + $optionsExtra), 2);
            $salesPrice   = round(max(0, $eval['selling_price'] + $optionsExtra), 2);
            $discAmt      = round(max(0, $regularPrice - $salesPrice), 2);
            return [
                "price"              => $regularPrice,
                "salesPrice"         => $salesPrice,
                "discountAmount"     => $discAmt,
                "discountPercentage" => $eval['discount_percentage'],
                "hasOffer"           => $eval['has_active_offer'],
                "offSymbol"          => $eval['has_active_offer'] ? '%' : ''
            ];
        }

        if (!array_key_exists('offer_enabled', $product) || $product['offer_enabled'] === null) {
            $basePrice = (float) ($product['price'] ?? 0) + $optionsExtra;
            $salesPrice = $basePrice;
            $discountAmount = 0;
            $offType = '';
            $comparePrice = (float) ($product['compare_price'] ?? 0);
            $offerType = (int) ($product['price_offer_type'] ?? 0);

            if ($basePrice > 0 && $comparePrice > 0) {
                if ($offerType === 1) {
                    $offType = 'RS';
                    $discountAmount = $comparePrice;
                    $salesPrice = $basePrice - $discountAmount;
                } elseif ($offerType === 2) {
                    $offType = '%';
                    $discountAmount = ($basePrice / 100) * $comparePrice;
                    $salesPrice = $basePrice - $discountAmount;
                }
            }
            $regRound   = round(max(0, $basePrice), 2);
            $salesRound = round(max(0, $salesPrice), 2);
            $discPct    = $regRound > 0 ? round((max(0, $regRound - $salesRound) / $regRound) * 100, 2) : 0.00;
            return [
                "price"              => $regRound,
                "salesPrice"         => $salesRound,
                "discountAmount"     => round(max(0, $discountAmount), 2),
                "discountPercentage" => $discPct,
                "hasOffer"           => ($salesRound < $regRound),
                "offSymbol"          => $offType
            ];
        }

        $eval = \App\Libraries\ProductOfferPricing::evaluate($product);
        $regularPrice = round(max(0, $eval['regular_price'] + $optionsExtra), 2);
        if ((int) ($product['product_type'] ?? 1) !== 1 && $eval['has_active_offer'] && $eval['offer_type'] === 'percentage') {
            $discAmt    = round(($regularPrice * $eval['discount_percentage']) / 100, 2);
            $salesPrice = round(max(0, $regularPrice - $discAmt), 2);
        } else {
            $salesPrice = round(max(0, $eval['selling_price'] + $optionsExtra), 2);
            $discAmt    = round(max(0, $regularPrice - $salesPrice), 2);
        }

        return [
            "price"              => $regularPrice,
            "salesPrice"         => $salesPrice,
            "discountAmount"     => $discAmt,
            "discountPercentage" => $eval['discount_percentage'],
            "hasOffer"           => $eval['has_active_offer'],
            "offSymbol"          => $eval['has_active_offer'] ? '%' : ''
        ];
    }
}

if (!function_exists('getCustomCardBasicPrice')) {
    /**
     * Computes only the Default Basic Price + product discount for Customized Product listing cards,
     * excluding optional customer-selected customization charges (size/font/color/addons).
     */
    function getCustomCardBasicPrice($productOrId): array {
        \App\Libraries\ProductOfferPricing::ensureColumns();

        $product = null;
        if (is_array($productOrId)) {
            $product = $productOrId;
        } elseif (is_object($productOrId)) {
            $id = (int) ($productOrId->id ?? 0);
            if ($id > 0) {
                $product = (new ProductManageModel())->find($id);
            }
            if (!$product) {
                $product = (array) $productOrId;
            }
        } elseif (is_numeric($productOrId) && (int) $productOrId > 0) {
            $product = (new ProductManageModel())->find((int) $productOrId);
        }

        if (empty($product)) {
            return [
                'regular_price'       => 0.0,
                'selling_price'       => 0.0,
                'discount_amount'     => 0.0,
                'discount_percentage' => 0.0,
                'has_discount'        => false,
                'discount_badge'      => '',
            ];
        }

        $eval        = \App\Libraries\ProductOfferPricing::evaluate($product);
        $hasDiscount = !empty($eval['has_active_offer']) && ($eval['selling_price'] < $eval['regular_price']);
        $pct         = (float) ($eval['discount_percentage'] ?? 0);
        $badge       = ($hasDiscount && $pct > 0)
            ? (rtrim(rtrim(number_format($pct, 2), '0'), '.') . '% OFF')
            : '';

        return [
            'regular_price'       => $eval['regular_price'],
            'selling_price'       => $eval['selling_price'],
            'discount_amount'     => $eval['discount_amount'],
            'discount_percentage' => $pct,
            'has_discount'        => $hasDiscount,
            'discount_badge'      => $badge,
        ];
    }
}