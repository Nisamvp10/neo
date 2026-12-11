<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteFaqModel extends Model
{
    protected $table         = 'website_faqs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'question',
        'answer',
        'status',
        'sort_order',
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
     * Auto-creates website_faqs table on first run if migration has not executed yet.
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
                CREATE TABLE IF NOT EXISTS `website_faqs` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `question` VARCHAR(350) NOT NULL,
                    `answer` TEXT NOT NULL,
                    `status` TINYINT(1) NOT NULL DEFAULT 1,
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `created_by` INT(11) DEFAULT NULL,
                    `updated_by` INT(11) DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_website_faqs_status_sort` (`status`, `sort_order`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            if (!$exists && $this->db->table($this->table)->countAllResults() === 0) {
                $now = date('Y-m-d H:i:s');
                $this->db->table($this->table)->insertBatch([
                    [
                        'question'   => 'How much does a customized neon sign cost?',
                        'answer'     => 'Prices for our custom LED neon signs start at highly competitive rates depending on your chosen size, font style, and complexity. You get end-to-end design mockup support, quality materials, and doorstep delivery.',
                        'status'     => 1,
                        'sort_order' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'I have my own design/logo. Can I get it customised into a neon sign?',
                        'answer'     => 'Yes! Share your logo, sketch, or artwork with our team on WhatsApp or through our Business Logo page, and we will craft a free digital mockup along with a tailored price quote.',
                        'status'     => 1,
                        'sort_order' => 2,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'How long will it take to deliver my neon sign?',
                        'answer'     => 'Each custom sign is handcrafted to order and typically ships within 4 to 7 business days with tracked protective delivery across India.',
                        'status'     => 1,
                        'sort_order' => 3,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'Can you do a rush order?',
                        'answer'     => 'Yes, express crafting and priority shipping are available for urgent events, weddings, and store launches. Message our team on WhatsApp with your required delivery date.',
                        'status'     => 1,
                        'sort_order' => 4,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'What are the small marks on my sign?',
                        'answer'     => 'Our neon signs are crafted by hand on precision laser-cut 6mm acrylic backing. Subtle crafting joints or micro-marks are normal in handcrafted signage and become virtually invisible once illuminated.',
                        'status'     => 1,
                        'sort_order' => 5,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'Does the neon sign buzz?',
                        'answer'     => 'No. We use modern 2nd-generation LED silicone flex tubing that operates silently, stays cool to the touch, and delivers vibrant glow without fragile glass or noisy transformers.',
                        'status'     => 1,
                        'sort_order' => 6,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'If I customize a sign using the online neon sign maker, what will be its exact size?',
                        'answer'     => 'The customizer displays the live estimated width and height dynamically calculated from your entered text, character count, and selected size tier.',
                        'status'     => 1,
                        'sort_order' => 7,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'How do I make sure that I mount my neon sign in a safe and secure manner?',
                        'answer'     => 'Every neon sign includes pre-drilled acrylic mounting holes along with compatible mounting hardware so you can hang or wall-mount it securely in minutes.',
                        'status'     => 1,
                        'sort_order' => 8,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'question'   => 'Can you have quality LED neon signs without the cords?',
                        'answer'     => 'Most wall-mounted LED neon signs connect via a discreet transparent cable to a certified 12V power adapter for full brightness, while compact tabletop sizes can optionally run on portable battery packs.',
                        'status'     => 1,
                        'sort_order' => 9,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'WebsiteFaqModel::ensureTableAndSeed failed: ' . $e->getMessage());
        }
    }

    /**
     * Fetch active FAQs sorted by sort_order ASC, id ASC for frontend display.
     */
    public function getActiveFaqs(): array
    {
        return $this->where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Fetch all FAQs for Admin management with optional search and status filter.
     */
    public function getAllFaqs(string $search = '', string $status = 'all'): array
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
                ->like('question', $search)
                ->orLike('answer', $search)
                ->groupEnd();
        }

        return $builder
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
