<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductInstallationModel extends Model
{
    protected $table         = 'product_installations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'product_id',
        'installation_required',
        'installation_title',
        'installation_description',
        'installation_instructions',
        'installation_images',
        'installation_video_url',
        'installation_charges',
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
                CREATE TABLE IF NOT EXISTS `product_installations` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT(11) NOT NULL,
                    `installation_required` TINYINT(1) NOT NULL DEFAULT 0,
                    `installation_title` VARCHAR(255) DEFAULT NULL,
                    `installation_description` TEXT DEFAULT NULL,
                    `installation_instructions` LONGTEXT DEFAULT NULL,
                    `installation_images` TEXT DEFAULT NULL,
                    `installation_video_url` VARCHAR(500) DEFAULT NULL,
                    `installation_charges` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_pi_product_id` (`product_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (\Throwable $e) {
            log_message('error', 'ProductInstallationModel::ensureSchema error: ' . $e->getMessage());
        }
    }

    public function getByProduct(int $productId): ?array
    {
        $row = $this->where('product_id', $productId)->first();
        if (!$row) {
            return null;
        }
        $imgs = json_decode((string) ($row['installation_images'] ?? '[]'), true);
        $row['images_list'] = is_array($imgs) ? array_values(array_filter($imgs)) : [];
        return $row;
    }
}
