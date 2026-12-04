<?php
namespace App\Models;

use CodeIgniter\Model;

class ChatbotModel extends Model
{
    protected $table         = 'chatbot_settings';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'is_enabled',
        'bot_name',
        'welcome_message',
        'system_instructions',
        'ai_provider',
        'ai_model',
        'api_key',
        'whatsapp_number',
        'whatsapp_message',
        'temperature',
        'updated_at',
    ];

    private static bool $tablesVerified = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureTables();
    }

    public function ensureTables(): void
    {
        if (self::$tablesVerified) {
            return;
        }
        self::$tablesVerified = true;

        try {
            $settingsExists = $this->db->tableExists('chatbot_settings');
            $faqsExists     = $this->db->tableExists('chatbot_faqs');

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `chatbot_settings` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
                    `bot_name` VARCHAR(100) NOT NULL DEFAULT 'Neon AI Assistant',
                    `welcome_message` TEXT NOT NULL,
                    `system_instructions` TEXT DEFAULT NULL,
                    `ai_provider` VARCHAR(40) NOT NULL DEFAULT 'gemini',
                    `ai_model` VARCHAR(100) NOT NULL DEFAULT 'gemini-2.5-flash',
                    `api_key` TEXT DEFAULT NULL,
                    `whatsapp_number` VARCHAR(30) DEFAULT NULL,
                    `whatsapp_message` VARCHAR(255) DEFAULT NULL,
                    `temperature` DECIMAL(3,2) NOT NULL DEFAULT 0.40,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `chatbot_faqs` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `question` VARCHAR(500) NOT NULL,
                    `answer` TEXT NOT NULL,
                    `category` VARCHAR(100) NOT NULL DEFAULT 'General',
                    `keywords` VARCHAR(500) DEFAULT NULL,
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `chatbot_documents` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `title` VARCHAR(255) NOT NULL,
                    `file_name` VARCHAR(255) NOT NULL,
                    `file_path` VARCHAR(500) NOT NULL,
                    `extracted_text` LONGTEXT DEFAULT NULL,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `chatbot_conversations` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `session_token` VARCHAR(100) NOT NULL,
                    `user_id` INT(11) DEFAULT NULL,
                    `visitor_ip` VARCHAR(45) DEFAULT NULL,
                    `page_url` VARCHAR(500) DEFAULT NULL,
                    `message_count` INT(11) NOT NULL DEFAULT 0,
                    `last_message_at` DATETIME DEFAULT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_session_token` (`session_token`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `chatbot_messages` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `conversation_id` INT(11) UNSIGNED NOT NULL,
                    `sender` ENUM('user','bot') NOT NULL DEFAULT 'user',
                    `message` TEXT NOT NULL,
                    `products_json` TEXT DEFAULT NULL,
                    `intent` VARCHAR(80) DEFAULT NULL,
                    `is_unanswered` TINYINT(1) NOT NULL DEFAULT 0,
                    `response_ms` INT(11) NOT NULL DEFAULT 0,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_conv_id` (`conversation_id`),
                    KEY `idx_unanswered` (`is_unanswered`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            if (!$settingsExists || $this->db->table('chatbot_settings')->countAllResults() === 0) {
                $defaultPhone = '';
                if ($this->db->tableExists('app_settings')) {
                    $row = $this->db->table('app_settings')->select('value')->where('name', 'phone')->get()->getRow();
                    if ($row && !empty($row->value)) {
                        $defaultPhone = preg_replace('/[^0-9]/', '', (string) $row->value);
                    }
                }

                $this->db->table('chatbot_settings')->insert([
                    'is_enabled'          => 1,
                    'bot_name'            => 'Neon AI Assistant',
                    'welcome_message'     => "Hey! Welcome to Neon Stories! ✨ Looking for a unique neon sign? I'm your AI assistant. Let me help you find the perfect glow!",
                    'system_instructions' => "You are a warm, knowledgeable, consultative AI Sales Executive for Neon Stories (custom handmade LED neon signs in India). Keep responses concise (2-4 sentences unless listing options), natural, and helpful. ONLY quote products, prices, discounts, coupons, and policies present in the provided store context. Never invent prices, delivery dates, or unverified policies. Ask helpful follow-up questions to narrow down room/space, text, font, color, and size, and invite customers to explore products or customize their neon sign without being pushy.",
                    'ai_provider'         => env('chatbot.provider', 'gemini'),
                    'ai_model'            => env('chatbot.model', 'gemini-2.5-flash'),
                    'api_key'             => '',
                    'whatsapp_number'     => $defaultPhone ?: '912659302003',
                    'whatsapp_message'    => 'Hi Neon Stories team! I would like help choosing/customizing a neon sign.',
                    'temperature'         => 0.40,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            if (!$faqsExists && $this->db->table('chatbot_faqs')->countAllResults() === 0) {
                $this->db->table('chatbot_faqs')->insertBatch([
                    [
                        'question'   => 'What warranty do Neon Stories signs come with?',
                        'answer'     => 'All Neon Stories LED neon signs include a 2-Year Glow Warranty covering LED neon tubing, wiring, and certified power adapters.',
                        'category'   => 'Warranty',
                        'keywords'   => 'warranty,guarantee,repair,replacement,adapter,led',
                        'sort_order' => 1,
                        'is_active'  => 1,
                    ],
                    [
                        'question'   => 'How do I customize my own neon sign?',
                        'answer'     => 'Visit our Customise Your Neon Light page to enter your custom text or name, choose your favorite font style, pick a neon color, select the size, and preview it live before ordering.',
                        'category'   => 'Customization',
                        'keywords'   => 'custom,customize,personalize,name,text,font,color,size,logo',
                        'sort_order' => 2,
                        'is_active'  => 1,
                    ],
                    [
                        'question'   => 'What payment methods are accepted?',
                        'answer'     => 'We accept secure payments via UPI, Debit & Credit Cards, NetBanking, and Razorpay supported wallets/EMI options.',
                        'category'   => 'Payments',
                        'keywords'   => 'payment,pay,upi,card,razorpay,cod,emi,netbanking',
                        'sort_order' => 3,
                        'is_active'  => 1,
                    ],
                    [
                        'question'   => 'Are Neon Stories signs safe and easy to install?',
                        'answer'     => 'Yes! Our signs are handcrafted with shatterproof LED neon flex on clear acrylic backing—energy-efficient, cool to touch, and shipped ready to mount with pre-drilled holes and mounting kit.',
                        'category'   => 'Product Info',
                        'keywords'   => 'install,installation,mount,wall,safe,power,plug,acrylic,outdoor,indoor',
                        'sort_order' => 4,
                        'is_active'  => 1,
                    ],
                    [
                        'question'   => 'Can I get a custom business logo neon sign?',
                        'answer'     => 'Yes! We create 100% custom business logos, cafe signs, office branding, and event backdrops. Visit our For Business page or connect with our team on WhatsApp for a free digital mockup.',
                        'category'   => 'Business',
                        'keywords'   => 'business,logo,shop,cafe,restaurant,office,branding,mockup,bulk',
                        'sort_order' => 5,
                        'is_active'  => 1,
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotModel ensureTables error: ' . $e->getMessage());
        }
    }

    public function getSettings(): array
    {
        $row = $this->orderBy('id', 'ASC')->first();
        return $row ?: [
            'id'                  => 1,
            'is_enabled'          => 1,
            'bot_name'            => 'Neon AI Assistant',
            'welcome_message'     => "Hey! Welcome to Neon Stories! ✨ Looking for a unique neon sign? I'm your AI assistant. Let me help you find the perfect glow!",
            'system_instructions' => '',
            'ai_provider'         => 'gemini',
            'ai_model'            => 'gemini-2.5-flash',
            'api_key'             => '',
            'whatsapp_number'     => '',
            'whatsapp_message'    => 'Hi Neon Stories team! I need help with a neon sign.',
            'temperature'         => 0.40,
        ];
    }
}
