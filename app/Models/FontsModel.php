<?php

namespace App\Models;

use CodeIgniter\Model;

class FontsModel extends Model
{
    protected $table         = 'fonts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'font_name',
        'font_file',
        'status',
        'created_at',
        'updated_at',
    ];

    private static bool $columnsEnsured = false;

    public function __construct()
    {
        parent::__construct();
        self::ensureColumns($this->db);
    }

    public static function ensureColumns($db = null): void
    {
        if (self::$columnsEnsured) {
            return;
        }
        self::$columnsEnsured = true;

        try {
            $db = $db ?: \Config\Database::connect();
            if (!$db->tableExists('fonts')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `fonts` (
                        `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                        `font_name` VARCHAR(120) NOT NULL,
                        `font_file` VARCHAR(255) DEFAULT NULL,
                        `status` TINYINT(1) NOT NULL DEFAULT 1,
                        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        `updated_at` DATETIME DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_fonts_status` (`status`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");
                return;
            }

            $additions = [
                'font_file'  => "ALTER TABLE `fonts` ADD COLUMN `font_file` VARCHAR(255) DEFAULT NULL",
                'status'     => "ALTER TABLE `fonts` ADD COLUMN `status` TINYINT(1) NOT NULL DEFAULT 1",
                'created_at' => "ALTER TABLE `fonts` ADD COLUMN `created_at` DATETIME DEFAULT NULL",
                'updated_at' => "ALTER TABLE `fonts` ADD COLUMN `updated_at` DATETIME DEFAULT NULL",
            ];
            foreach ($additions as $col => $sql) {
                if (!$db->fieldExists($col, 'fonts')) {
                    $db->query($sql);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'FontsModel::ensureColumns error: ' . $e->getMessage());
        }
    }

    public function getActiveFonts(): array
    {
        return $this->groupStart()
            ->where('status', 1)
            ->orWhere('status IS NULL', null, false)
            ->groupEnd()
            ->orderBy('font_name', 'ASC')
            ->findAll();
    }

    public function getAllFonts(string $search = '', string $status = 'all'): array
    {
        $builder = $this->db->table($this->table);

        if ($status === '1' || $status === 'active') {
            $builder->where('status', 1);
        } elseif ($status === '0' || $status === 'inactive') {
            $builder->where('status', 0);
        }

        $search = trim($search);
        if ($search !== '') {
            $builder->groupStart()
                ->like('font_name', $search)
                ->orLike('font_file', $search)
                ->groupEnd();
        }

        return $builder
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public static function detectCssFormat(string $filePath): string
    {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        return match ($ext) {
            'woff2' => 'woff2',
            'woff'  => 'woff',
            'otf'   => 'opentype',
            'eot'   => 'embedded-opentype',
            default => 'truetype',
        };
    }
}
