<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductVariantsInstallationsSpecsTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('product_variants')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'product_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'variant_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'variant_description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'features_specs' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'regular_price' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'offer_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'offer_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'fixed',
                ],
                'offer_value' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'offer_price' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'discount_percentage' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0.00,
                ],
                'offer_start_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'offer_end_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'variant_image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'sort_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'status' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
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
            $this->forge->addKey(['product_id', 'status', 'sort_order'], false, false, 'idx_pv_product_status_sort');
            $this->forge->createTable('product_variants', true);
        }

        if (!$this->db->tableExists('product_installations')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'product_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'installation_required' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'installation_title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'installation_description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'installation_instructions' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'installation_images' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'installation_video_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                    'null'       => true,
                ],
                'installation_charges' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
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
            $this->forge->addUniqueKey('product_id', 'uniq_pi_product_id');
            $this->forge->createTable('product_installations', true);
        }

        if (!$this->db->tableExists('product_specifications')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'product_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'spec_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'spec_value' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                ],
                'sort_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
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
            $this->forge->addKey(['product_id', 'sort_order'], false, false, 'idx_ps_product_sort');
            $this->forge->createTable('product_specifications', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('product_variants', true);
        $this->forge->dropTable('product_installations', true);
        $this->forge->dropTable('product_specifications', true);
    }
}
