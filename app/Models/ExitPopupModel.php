<?php
namespace App\Models;

use CodeIgniter\Model;

class ExitPopupModel extends Model
{
    protected $table         = 'exit_popups';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'title',
        'highlight_text',
        'badge_text',
        'description',
        'image',
        'coupon_code',
        'cta_text',
        'cta_url',
        'collect_email',
        'trigger_mouse_leave',
        'inactivity_seconds',
        'cooldown_days',
        'show_on',
        'impressions',
        'conversions',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    private static bool $tablesVerified = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureTables();
    }

    /**
     * Ensure exit_popups and exit_popup_leads tables exist.
     * Seeds a default exit-intent campaign only on first-time table creation.
     */
    public function ensureTables(): void
    {
        if (self::$tablesVerified) {
            return;
        }
        self::$tablesVerified = true;

        try {
            $tableExists = $this->db->tableExists('exit_popups');

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `exit_popups` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `title` VARCHAR(255) NOT NULL,
                    `highlight_text` VARCHAR(120) DEFAULT NULL,
                    `badge_text` VARCHAR(120) DEFAULT NULL,
                    `description` TEXT DEFAULT NULL,
                    `image` VARCHAR(255) DEFAULT NULL,
                    `coupon_code` VARCHAR(60) DEFAULT NULL,
                    `cta_text` VARCHAR(120) DEFAULT NULL,
                    `cta_url` VARCHAR(255) DEFAULT NULL,
                    `collect_email` TINYINT(1) NOT NULL DEFAULT 1,
                    `trigger_mouse_leave` TINYINT(1) NOT NULL DEFAULT 1,
                    `inactivity_seconds` INT(11) NOT NULL DEFAULT 0,
                    `cooldown_days` INT(11) NOT NULL DEFAULT 1,
                    `show_on` VARCHAR(50) NOT NULL DEFAULT 'all',
                    `impressions` INT(11) NOT NULL DEFAULT 0,
                    `conversions` INT(11) NOT NULL DEFAULT 0,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_by` INT(11) DEFAULT NULL,
                    `updated_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `exit_popup_leads` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `popup_id` INT(11) UNSIGNED DEFAULT NULL,
                    `email` VARCHAR(191) DEFAULT NULL,
                    `phone` VARCHAR(50) DEFAULT NULL,
                    `coupon_code` VARCHAR(60) DEFAULT NULL,
                    `page_url` VARCHAR(500) DEFAULT NULL,
                    `ip_address` VARCHAR(45) DEFAULT NULL,
                    `user_agent` VARCHAR(255) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_popup_id` (`popup_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            if (!$tableExists) {
                $count = $this->db->table('exit_popups')->countAllResults();
                if ($count === 0) {
                    $this->db->table('exit_popups')->insert([
                        'title'               => "Wait! Don't Leave Without Your 10% OFF",
                        'highlight_text'      => '10% OFF',
                        'badge_text'          => 'EXCLUSIVE EXIT OFFER',
                        'description'         => 'Light up your space with a handcrafted LED neon sign. Unlock your instant discount code before you go!',
                        'image'               => '',
                        'coupon_code'         => 'NEON10',
                        'cta_text'            => 'Customize Your Neon',
                        'cta_url'             => 'collections/customize',
                        'collect_email'       => 1,
                        'trigger_mouse_leave' => 1,
                        'inactivity_seconds'  => 0,
                        'cooldown_days'       => 1,
                        'show_on'             => 'exclude_checkout',
                        'impressions'         => 0,
                        'conversions'         => 0,
                        'is_active'           => 1,
                        'created_at'          => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'ExitPopupModel ensureTables error: ' . $e->getMessage());
        }
    }

    public function getAllPopups(string $search = ''): array
    {
        $builder = $this->db->table($this->table);
        if ($search !== '') {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('coupon_code', $search)
                ->orLike('badge_text', $search)
                ->groupEnd();
        }
        return $builder->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function getActivePopup(): ?array
    {
        $row = $this->db->table($this->table)
            ->where('is_active', 1)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function incrementMetric(int $id, string $column): void
    {
        if (!in_array($column, ['impressions', 'conversions'], true) || $id <= 0) {
            return;
        }
        $this->db->table($this->table)
            ->where('id', $id)
            ->set($column, "{$column} + 1", false)
            ->update();
    }
}
