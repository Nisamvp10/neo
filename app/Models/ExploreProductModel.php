<?php

namespace App\Models;

use CodeIgniter\Model;

class ExploreProductModel extends Model
{
    protected $table         = 'explore_products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'title',
        'short_description',
        'image',
        'image_alt',
        'link_type',
        'target_id',
        'destination_link',
        'sort_order',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    private static bool $tableVerified = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureTableAndSeed();
    }

    /**
     * Auto-creates the explore_products table if migration hasn't run yet,
     * and seeds starter cards only on first-time creation.
     */
    public function ensureTableAndSeed(): void
    {
        if (self::$tableVerified) {
            return;
        }
        self::$tableVerified = true;

        try {
            $tableExists = $this->db->tableExists($this->table);

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `explore_products` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `title` VARCHAR(150) NOT NULL,
                    `short_description` VARCHAR(500) DEFAULT NULL,
                    `image` VARCHAR(255) DEFAULT NULL,
                    `image_alt` VARCHAR(200) DEFAULT NULL,
                    `link_type` VARCHAR(20) NOT NULL DEFAULT 'custom',
                    `target_id` INT(11) UNSIGNED DEFAULT NULL,
                    `destination_link` VARCHAR(500) NOT NULL DEFAULT '',
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_by` INT(11) DEFAULT NULL,
                    `updated_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_explore_active_sort` (`is_active`, `sort_order`),
                    KEY `idx_explore_link_type` (`link_type`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            if (!$tableExists) {
                $count = $this->db->table($this->table)->countAllResults();
                if ($count === 0) {
                    $now = date('Y-m-d H:i:s');
                    $this->db->table($this->table)->insertBatch([
                        [
                            'title'             => 'Neon Signs',
                            'short_description' => 'Handcrafted LED neon wall art designed to brighten bedrooms, studios, and living spaces.',
                            'image'             => 'public/assets/template/assets/images/c1.png',
                            'image_alt'         => 'Custom Neon Signs collection by Neon Stories',
                            'link_type'         => 'custom',
                            'target_id'         => null,
                            'destination_link'  => 'products',
                            'sort_order'        => 1,
                            'is_active'         => 1,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ],
                        [
                            'title'             => 'Custom LED Signs',
                            'short_description' => 'Turn any name, quote, or vibe into a personalized glowing centerpiece in your favorite font.',
                            'image'             => 'public/assets/template/assets/images/c2.png',
                            'image_alt'         => 'Custom LED Signs personalized designer tool',
                            'link_type'         => 'custom',
                            'target_id'         => null,
                            'destination_link'  => 'collections/customize',
                            'sort_order'        => 2,
                            'is_active'         => 1,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ],
                        [
                            'title'             => 'Business Logo',
                            'short_description' => 'Make cafes, salons, retail stores, and offices unforgettable with crisp branded signage.',
                            'image'             => 'public/assets/template/assets/images/business-logo.jpg',
                            'image_alt'         => 'Custom Business Logo Neon Signs',
                            'link_type'         => 'custom',
                            'target_id'         => null,
                            'destination_link'  => 'for-business',
                            'sort_order'        => 3,
                            'is_active'         => 1,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ],
                        [
                            'title'             => 'Best Sellers',
                            'short_description' => 'Explore our most-loved neon creations chosen by creators, gamers, and gift shoppers.',
                            'image'             => 'public/assets/template/assets/images/c3.png',
                            'image_alt'         => 'Best Selling Neon Signs collection',
                            'link_type'         => 'custom',
                            'target_id'         => null,
                            'destination_link'  => 'offers',
                            'sort_order'        => 4,
                            'is_active'         => 1,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ],
                    ]);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'ExploreProductModel::ensureTableAndSeed failed: ' . $e->getMessage());
        }
    }

    /**
     * Fetch active cards sorted by display order for frontend display.
     */
    public function getActiveCards(): array
    {
        $cards = $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($cards)) {
            return [];
        }

        $categorySlugMap = $this->fetchSlugMap('categories', 'id', 'slug', ['is_active' => 1]);
        $productSlugMap  = $this->fetchSlugMap('product_management', 'id', 'slug', ['product_status' => 1]);

        foreach ($cards as &$card) {
            $card['resolved_url'] = self::resolveDestinationUrl($card, $categorySlugMap, $productSlugMap);
        }
        unset($card);

        return $cards;
    }

    /**
     * Fetch all cards with optional search and status filters for admin listing.
     */
    public function getAllCards(string $search = '', string $status = 'all'): array
    {
        $builder = $this->db->table($this->table);

        if ($status === '1' || $status === 'active') {
            $builder->where('is_active', 1);
        } elseif ($status === '0' || $status === 'inactive') {
            $builder->where('is_active', 0);
        }

        $search = trim($search);
        if ($search !== '') {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('short_description', $search)
                ->orLike('destination_link', $search)
                ->orLike('image_alt', $search)
                ->groupEnd();
        }

        $rows = $builder
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $categorySlugMap = $this->fetchSlugMap('categories', 'id', 'slug');
        $productSlugMap  = $this->fetchSlugMap('product_management', 'id', 'slug');

        foreach ($rows as &$row) {
            $row['resolved_url'] = self::resolveDestinationUrl($row, $categorySlugMap, $productSlugMap);
        }
        unset($row);

        return $rows;
    }

    /**
     * Resolves the card's clickable URL based on link_type, target_id, and destination_link.
     */
    public static function resolveDestinationUrl(array $card, array $categorySlugMap = [], array $productSlugMap = [], ?callable $urlBuilder = null): string
    {
        $buildUrl = $urlBuilder ?? static function (string $path): string {
            return function_exists('base_url') ? base_url($path) : '/' . ltrim($path, '/');
        };

        $linkType = strtolower(trim((string) ($card['link_type'] ?? 'custom')));
        $targetId = (int) ($card['target_id'] ?? 0);
        $rawLink  = trim((string) ($card['destination_link'] ?? ''));

        if ($linkType === 'category' && $targetId > 0 && !empty($categorySlugMap[$targetId])) {
            return $buildUrl('collections/' . ltrim((string) $categorySlugMap[$targetId], '/'));
        }

        if ($linkType === 'product' && $targetId > 0 && !empty($productSlugMap[$targetId])) {
            return $buildUrl('product-details/' . ltrim((string) $productSlugMap[$targetId], '/'));
        }

        if ($rawLink === '') {
            return $buildUrl('products');
        }

        if (preg_match('/^(https?:\/\/|#)/i', $rawLink)) {
            return $rawLink;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $rawLink) || strpos($rawLink, '//') === 0) {
            return $buildUrl('products');
        }

        if (strpos($rawLink, '/') === 0) {
            return $buildUrl(ltrim($rawLink, '/'));
        }

        return $buildUrl($rawLink);
    }

    /**
     * Builds an [id => slug] lookup map from an existing table without altering it.
     */
    private function fetchSlugMap(string $table, string $idCol, string $slugCol, array $where = []): array
    {
        try {
            if (!$this->db->tableExists($table)) {
                return [];
            }

            $builder = $this->db->table($table)->select("$idCol, $slugCol");
            if (!empty($where)) {
                $builder->where($where);
            }

            $rows = $builder->get()->getResultArray();
            $map  = [];
            foreach ($rows as $row) {
                if (!empty($row[$idCol]) && !empty($row[$slugCol])) {
                    $map[(int) $row[$idCol]] = $row[$slugCol];
                }
            }
            return $map;
        } catch (\Throwable $e) {
            log_message('error', "ExploreProductModel::fetchSlugMap($table) error: " . $e->getMessage());
            return [];
        }
    }
}
