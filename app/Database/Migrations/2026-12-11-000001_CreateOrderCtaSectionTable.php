<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderCtaSectionTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('order_cta_sections')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'heading' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'default'    => 'Talk to us to place your order',
            ],
            'step1_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => '01',
            ],
            'step1_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'step1_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'step1_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '#1CE8E8',
            ],
            'step2_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => '02',
            ],
            'step2_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'step2_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'step2_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '#A855F7',
            ],
            'step3_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => '03',
            ],
            'step3_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'step3_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'step3_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '#C8F028',
            ],
            'button_text' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'default'    => 'WhatsApp Us',
            ],
            'whatsapp_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => '',
            ],
            'whatsapp_message' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'default'    => 'Hi! I would like to discuss a custom neon sign order.',
            ],
            'custom_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'default'    => '',
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'default'    => '',
            ],
            'image_alt' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'default'    => 'Talk to us to place your custom neon sign order',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'updated_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('is_active', false, false, 'idx_order_cta_active');
        $this->forge->createTable('order_cta_sections', true);

        $now = date('Y-m-d H:i:s');
        $this->db->table('order_cta_sections')->insert([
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

    public function down()
    {
        $this->forge->dropTable('order_cta_sections', true);
    }
}
