<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVariantModel extends Model
{
    protected $table         = 'product_variants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'product_id',
        'variant_name',
        'variant_description',
        'features_specs',
        'regular_price',
        'offer_enabled',
        'offer_type',
        'offer_value',
        'offer_price',
        'discount_percentage',
        'offer_start_date',
        'offer_end_date',
        'variant_image',
        'sort_order',
        'status',
        'created_at',
        'updated_at',
    ];

    private static bool $schemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        self::ensureSchema($this->db);
    }

    /**
     * Safe runtime bootstrap if migrations have not yet been executed manually.
     */
    public static function ensureSchema($db = null): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $db = $db ?: \Config\Database::connect();
            $db->query("
                CREATE TABLE IF NOT EXISTS `product_variants` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT(11) NOT NULL,
                    `variant_name` VARCHAR(150) NOT NULL,
                    `variant_description` TEXT DEFAULT NULL,
                    `features_specs` TEXT DEFAULT NULL,
                    `regular_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                    `offer_enabled` TINYINT(1) NOT NULL DEFAULT 0,
                    `offer_type` VARCHAR(20) NOT NULL DEFAULT 'fixed',
                    `offer_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                    `offer_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                    `discount_percentage` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
                    `offer_start_date` DATE DEFAULT NULL,
                    `offer_end_date` DATE DEFAULT NULL,
                    `variant_image` VARCHAR(255) DEFAULT NULL,
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `status` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_pv_product_status_sort` (`product_id`, `status`, `sort_order`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (\Throwable $e) {
            log_message('error', 'ProductVariantModel::ensureSchema error: ' . $e->getMessage());
        }
    }

    public function getActiveByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
            ->where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function getAllByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
