<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderCtaSectionModel extends Model
{
    protected $table         = 'order_cta_sections';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'heading',
        'step1_number',
        'step1_title',
        'step1_description',
        'step1_color',
        'step2_number',
        'step2_title',
        'step2_description',
        'step2_color',
        'step3_number',
        'step3_title',
        'step3_description',
        'step3_color',
        'button_text',
        'whatsapp_number',
        'whatsapp_message',
        'custom_url',
        'image',
        'image_alt',
        'is_active',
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
     * Auto-creates order_cta_sections table on first run if migration has not executed yet.
     */
    public function ensureTableAndSeed(): void
    {
        if (self::$tableVerified) {
            return;
        }
        self::$tableVerified = true;

        try {
            $exists = $this->db->tableExists($this->table);

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `order_cta_sections` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `heading` VARCHAR(200) NOT NULL DEFAULT 'Talk to us to place your order',
                    `step1_number` VARCHAR(10) NOT NULL DEFAULT '01',
                    `step1_title` VARCHAR(150) NOT NULL,
                    `step1_description` VARCHAR(300) DEFAULT NULL,
                    `step1_color` VARCHAR(20) NOT NULL DEFAULT '#1CE8E8',
                    `step2_number` VARCHAR(10) NOT NULL DEFAULT '02',
                    `step2_title` VARCHAR(150) NOT NULL,
                    `step2_description` VARCHAR(300) DEFAULT NULL,
                    `step2_color` VARCHAR(20) NOT NULL DEFAULT '#A855F7',
                    `step3_number` VARCHAR(10) NOT NULL DEFAULT '03',
                    `step3_title` VARCHAR(150) NOT NULL,
                    `step3_description` VARCHAR(300) DEFAULT NULL,
                    `step3_color` VARCHAR(20) NOT NULL DEFAULT '#C8F028',
                    `button_text` VARCHAR(80) NOT NULL DEFAULT 'WhatsApp Us',
                    `whatsapp_number` VARCHAR(30) NOT NULL DEFAULT '',
                    `whatsapp_message` VARCHAR(300) NOT NULL DEFAULT '',
                    `custom_url` VARCHAR(500) NOT NULL DEFAULT '',
                    `image` VARCHAR(255) NOT NULL DEFAULT '',
                    `image_alt` VARCHAR(200) NOT NULL DEFAULT 'Talk to us to place your order',
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `updated_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_order_cta_active` (`is_active`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            if (!$exists && $this->db->table($this->table)->countAllResults() === 0) {
                $now = date('Y-m-d H:i:s');
                $this->db->table($this->table)->insert([
                    'heading'           => 'Talk to us to place your order',
                    'step1_number'      => '01',
                    'step1_title'       => 'Tell Us What You Want',
                    'step1_description' => 'Tell us your requirement on WhatsApp',
                    'step1_color'       => '#1CE8E8',
                    'step2_number'      => '02',
                    'step2_title'       => 'We Take Extra Step',
                    'step2_description' => 'Get a mock up. See how exactly this looks and get a price quote',
                    'step2_color'       => '#A855F7',
                    'step3_number'      => '03',
                    'step3_title'       => 'Design Finalize and Shipped!',
                    'step3_description' => 'Finalize design. You confirm if this looks good. Production starts. Get your product',
                    'step3_color'       => '#C8F028',
                    'button_text'       => 'WhatsApp Us',
                    'whatsapp_number'   => '',
                    'whatsapp_message'  => 'Hi Neon Stories! I want to share my neon sign idea and get a mockup & price quote.',
                    'custom_url'        => '',
                    'image'             => 'public/assets/template/assets/images/about-hero.png',
                    'image_alt'         => 'Neon Stories custom neon sign specialist ready on WhatsApp',
                    'is_active'         => 1,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'OrderCtaSectionModel::ensureTableAndSeed failed: ' . $e->getMessage());
        }
    }

    /**
     * Fetch the active section configuration for frontend rendering.
     */
    public function getActiveSection(): ?array
    {
        $row = $this->where('is_active', 1)->orderBy('id', 'ASC')->first();
        if (!$row) {
            return null;
        }
        $row['resolved_cta_url'] = self::resolveActionUrl($row);
        return $row;
    }

    /**
     * Fetch the primary record for Admin editing (creates default row if missing).
     */
    public function getPrimaryRecord(): ?array
    {
        return $this->orderBy('id', 'ASC')->first();
    }

    /**
     * Build safe WhatsApp or custom CTA URL.
     */
    public static function resolveActionUrl(array $row, ?string $fallbackPhone = null): string
    {
        $customUrl = trim((string) ($row['custom_url'] ?? ''));
        if ($customUrl !== '') {
            if (preg_match('/^(https?:\/\/|#)/i', $customUrl)) {
                return $customUrl;
            }
            if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $customUrl) || strpos($customUrl, '//') === 0) {
                return function_exists('base_url') ? base_url('contact') : '/contact';
            }
            return function_exists('base_url') ? base_url(ltrim($customUrl, '/')) : '/' . ltrim($customUrl, '/');
        }

        $phone = trim((string) ($row['whatsapp_number'] ?? ''));
        if ($phone === '') {
            if ($fallbackPhone !== null) {
                $phone = $fallbackPhone;
            } elseif (function_exists('getappdata')) {
                $phone = (string) getappdata('phone');
            }
        }

        $digits = preg_replace('/[^0-9]/', '', $phone);
        if ($digits === '') {
            return function_exists('base_url') ? base_url('contact') : '/contact';
        }

        $message = trim((string) ($row['whatsapp_message'] ?? 'Hi! I would like to place a custom neon sign order.'));
        $query   = $message !== '' ? '?text=' . rawurlencode($message) : '';

        return 'https://wa.me/' . $digits . $query;
    }
}
