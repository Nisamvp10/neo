<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductSpecificationModel extends Model
{
    protected $table         = 'product_specifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'product_id',
        'spec_name',
        'spec_value',
        'sort_order',
        'created_at',
        'updated_at',
    ];

    private static bool $schemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        self::ensureSchema($this->db);
    }

    public static function ensureSchema($db = null): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $db = $db ?: \Config\Database::connect();
            $db->query("
                CREATE TABLE IF NOT EXISTS `product_specifications` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT(11) NOT NULL,
                    `spec_name` VARCHAR(150) NOT NULL,
                    `spec_value` VARCHAR(500) NOT NULL,
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_ps_product_sort` (`product_id`, `sort_order`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (\Throwable $e) {
            log_message('error', 'ProductSpecificationModel::ensureSchema error: ' . $e->getMessage());
        }
    }

    public function getByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
