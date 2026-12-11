<?php

namespace App\Libraries;

class ProductOfferPricing
{
    private static bool $columnsEnsured = false;

    /**
     * Runtime column safeguard if migration has not run yet.
     */
    public static function ensureColumns($db = null): void
    {
        if (self::$columnsEnsured) {
            return;
        }
        self::$columnsEnsured = true;

        try {
            $db = $db ?: \Config\Database::connect();

            if ($db->tableExists('product_management')) {
                $pmAdditions = [
                    'seo_keywords'        => "ALTER TABLE `product_management` ADD COLUMN `seo_keywords` TEXT DEFAULT NULL",
                    'features_benefits'   => "ALTER TABLE `product_management` ADD COLUMN `features_benefits` LONGTEXT DEFAULT NULL",
                    'offer_enabled'       => "ALTER TABLE `product_management` ADD COLUMN `offer_enabled` TINYINT(1) DEFAULT NULL",
                    'offer_type'          => "ALTER TABLE `product_management` ADD COLUMN `offer_type` VARCHAR(20) NOT NULL DEFAULT 'fixed'",
                    'offer_value'         => "ALTER TABLE `product_management` ADD COLUMN `offer_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00",
                    'offer_price'         => "ALTER TABLE `product_management` ADD COLUMN `offer_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00",
                    'discount_percentage' => "ALTER TABLE `product_management` ADD COLUMN `discount_percentage` DECIMAL(6,2) NOT NULL DEFAULT 0.00",
                    'offer_start_date'    => "ALTER TABLE `product_management` ADD COLUMN `offer_start_date` DATE DEFAULT NULL",
                    'offer_end_date'      => "ALTER TABLE `product_management` ADD COLUMN `offer_end_date` DATE DEFAULT NULL",
                ];
                foreach ($pmAdditions as $col => $sql) {
                    if (!$db->fieldExists($col, 'product_management')) {
                        $db->query($sql);
                    }
                }
            }

            foreach (['cart_items', 'customer_orders_items'] as $tbl) {
                if ($db->tableExists($tbl)) {
                    $snapAdditions = [
                        'variant_id'          => "ALTER TABLE `{$tbl}` ADD COLUMN `variant_id` INT(11) UNSIGNED DEFAULT NULL",
                        'variant_name'        => "ALTER TABLE `{$tbl}` ADD COLUMN `variant_name` VARCHAR(150) DEFAULT NULL",
                        'regular_price'       => "ALTER TABLE `{$tbl}` ADD COLUMN `regular_price` DECIMAL(12,2) DEFAULT NULL",
                        'offer_price'         => "ALTER TABLE `{$tbl}` ADD COLUMN `offer_price` DECIMAL(12,2) DEFAULT NULL",
                        'discount_percentage' => "ALTER TABLE `{$tbl}` ADD COLUMN `discount_percentage` DECIMAL(6,2) DEFAULT NULL",
                        'installation_charge' => "ALTER TABLE `{$tbl}` ADD COLUMN `installation_charge` DECIMAL(12,2) NOT NULL DEFAULT 0.00",
                    ];
                    foreach ($snapAdditions as $col => $sql) {
                        if (!$db->fieldExists($col, $tbl)) {
                            $db->query($sql);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'ProductOfferPricing::ensureColumns error: ' . $e->getMessage());
        }
    }

    /**
     * Compute offer values & final selling price for either a product or a variant.
     * Supports both explicit modern offer config and untouched legacy compare_price fallback.
     *
     * @return array{
     *   regular_price: float,
     *   offer_price: float,
     *   selling_price: float,
     *   discount_amount: float,
     *   discount_percentage: float,
     *   has_active_offer: bool,
     *   offer_enabled: bool,
     *   offer_type: string,
     *   offer_value: float
     * }
     */
    public static function evaluate(array $entity, ?string $today = null): array
    {
        $regularPrice = round(max(0, (float) ($entity['regular_price'] ?? $entity['price'] ?? 0)), 2);
        $today        = $today ?: date('Y-m-d');

        // Untouched legacy fallback (rows created prior to offer_enabled column addition)
        if (!array_key_exists('offer_enabled', $entity) || $entity['offer_enabled'] === null) {
            $compareVal = (float) ($entity['compare_price'] ?? 0);
            $legacyType = (int) ($entity['price_offer_type'] ?? 0);
            $selling    = $regularPrice;
            $discAmt    = 0.0;
            $discPct    = 0.0;

            if ($regularPrice > 0 && $compareVal > 0) {
                if ($legacyType === 1) {
                    $discAmt = min($regularPrice, $compareVal);
                    $selling = round(max(0, $regularPrice - $discAmt), 2);
                    $discPct = round(($discAmt / $regularPrice) * 100, 2);
                } elseif ($legacyType === 2) {
                    $discPct = round(min(100, max(0, $compareVal)), 2);
                    $discAmt = round(($regularPrice * $discPct) / 100, 2);
                    $selling = round(max(0, $regularPrice - $discAmt), 2);
                }
            }

            $hasOffer = ($discAmt > 0 && $selling < $regularPrice);

            return [
                'regular_price'       => $regularPrice,
                'offer_price'         => $hasOffer ? $selling : $regularPrice,
                'selling_price'       => $selling,
                'discount_amount'     => round($discAmt, 2),
                'discount_percentage' => round($discPct, 2),
                'has_active_offer'    => $hasOffer,
                'offer_enabled'       => $hasOffer,
                'offer_type'          => $legacyType === 2 ? 'percentage' : 'fixed',
                'offer_value'         => $compareVal,
            ];
        }

        $offerEnabled = ((int) $entity['offer_enabled'] === 1);
        $offerType    = strtolower(trim((string) ($entity['offer_type'] ?? 'fixed')));
        if (!in_array($offerType, ['fixed', 'percentage'], true)) {
            $offerType = 'fixed';
        }
        $offerValue = (float) ($entity['offer_value'] ?? 0);
        $startDate  = trim((string) ($entity['offer_start_date'] ?? ''));
        $endDate    = trim((string) ($entity['offer_end_date'] ?? ''));

        if (!$offerEnabled || $regularPrice <= 0) {
            return [
                'regular_price'       => $regularPrice,
                'offer_price'         => $regularPrice,
                'selling_price'       => $regularPrice,
                'discount_amount'     => 0.00,
                'discount_percentage' => 0.00,
                'has_active_offer'    => false,
                'offer_enabled'       => $offerEnabled,
                'offer_type'          => $offerType,
                'offer_value'         => $offerValue,
            ];
        }

        // Schedule window guard
        if ($startDate !== '' && $startDate !== '0000-00-00' && $today < $startDate) {
            return [
                'regular_price'       => $regularPrice,
                'offer_price'         => $regularPrice,
                'selling_price'       => $regularPrice,
                'discount_amount'     => 0.00,
                'discount_percentage' => 0.00,
                'has_active_offer'    => false,
                'offer_enabled'       => true,
                'offer_type'          => $offerType,
                'offer_value'         => $offerValue,
            ];
        }
        if ($endDate !== '' && $endDate !== '0000-00-00' && $today > $endDate) {
            return [
                'regular_price'       => $regularPrice,
                'offer_price'         => $regularPrice,
                'selling_price'       => $regularPrice,
                'discount_amount'     => 0.00,
                'discount_percentage' => 0.00,
                'has_active_offer'    => false,
                'offer_enabled'       => true,
                'offer_type'          => $offerType,
                'offer_value'         => $offerValue,
            ];
        }

        if ($offerType === 'fixed') {
            $offerPrice = round(max(0, min($regularPrice, $offerValue)), 2);
            $discAmt    = round($regularPrice - $offerPrice, 2);
            $discPct    = $regularPrice > 0 ? round(($discAmt / $regularPrice) * 100, 2) : 0.00;
        } else {
            $discPct    = round(max(0, min(100, $offerValue)), 2);
            $offerPrice = round(max(0, $regularPrice - ($regularPrice * $discPct / 100)), 2);
            $discAmt    = round($regularPrice - $offerPrice, 2);
        }

        $hasOffer = ($discAmt > 0 && $offerPrice < $regularPrice);

        return [
            'regular_price'       => $regularPrice,
            'offer_price'         => $hasOffer ? $offerPrice : $regularPrice,
            'selling_price'       => $hasOffer ? $offerPrice : $regularPrice,
            'discount_amount'     => $hasOffer ? $discAmt : 0.00,
            'discount_percentage' => $hasOffer ? $discPct : 0.00,
            'has_active_offer'    => $hasOffer,
            'offer_enabled'       => true,
            'offer_type'          => $offerType,
            'offer_value'         => $offerValue,
        ];
    }

    /**
     * Validate and compute offer fields during Admin Save (returns error message or computed values).
     */
    public static function validateAdminOffer(
        float $regularPrice,
        bool $offerEnabled,
        string $offerType,
        $rawOfferValue,
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        if ($regularPrice < 0) {
            return ['valid' => false, 'error' => 'Regular price cannot be negative.'];
        }

        $offerType = strtolower(trim($offerType));
        if (!in_array($offerType, ['fixed', 'percentage'], true)) {
            $offerType = 'fixed';
        }

        $startDate = ($startDate !== null && trim($startDate) !== '') ? trim($startDate) : null;
        $endDate   = ($endDate !== null && trim($endDate) !== '') ? trim($endDate) : null;

        if (!$offerEnabled) {
            return [
                'valid'               => true,
                'offer_enabled'       => 0,
                'offer_type'          => $offerType,
                'offer_value'         => 0.00,
                'offer_price'         => round($regularPrice, 2),
                'discount_percentage' => 0.00,
                'offer_start_date'    => $startDate,
                'offer_end_date'      => $endDate,
            ];
        }

        if ($rawOfferValue === '' || $rawOfferValue === null || !is_numeric($rawOfferValue)) {
            return ['valid' => false, 'error' => 'Please enter a valid offer value.'];
        }

        $offerValue = (float) $rawOfferValue;
        if ($offerValue < 0) {
            return ['valid' => false, 'error' => 'Offer price / discount cannot be negative.'];
        }

        if ($offerType === 'fixed') {
            if ($offerValue > $regularPrice) {
                return ['valid' => false, 'error' => 'Fixed offer price cannot exceed the regular price.'];
            }
            $offerPrice = round($offerValue, 2);
            $discPct    = $regularPrice > 0
                ? round((($regularPrice - $offerPrice) / $regularPrice) * 100, 2)
                : 0.00;
        } else {
            if ($offerValue > 100) {
                return ['valid' => false, 'error' => 'Discount percentage must be between 0 and 100.'];
            }
            $discPct    = round($offerValue, 2);
            $offerPrice = round(max(0, $regularPrice - ($regularPrice * $discPct / 100)), 2);
        }

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            return ['valid' => false, 'error' => 'Offer end date cannot be earlier than start date.'];
        }

        return [
            'valid'               => true,
            'offer_enabled'       => 1,
            'offer_type'          => $offerType,
            'offer_value'         => round($offerValue, 2),
            'offer_price'         => $offerPrice,
            'discount_percentage' => $discPct,
            'offer_start_date'    => $startDate,
            'offer_end_date'      => $endDate,
        ];
    }
}
