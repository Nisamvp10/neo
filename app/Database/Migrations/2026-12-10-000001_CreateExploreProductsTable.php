<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExploreProductsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('explore_products')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'short_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'image_alt' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'link_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'custom',
            ],
            'target_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'destination_link' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'default'    => '',
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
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
        $this->forge->addKey(['is_active', 'sort_order'], false, false, 'idx_explore_active_sort');
        $this->forge->addKey('link_type', false, false, 'idx_explore_link_type');
        $this->forge->createTable('explore_products', true);

        $now = date('Y-m-d H:i:s');
        $this->db->table('explore_products')->insertBatch([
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

    public function down()
    {
        $this->forge->dropTable('explore_products', true);
    }
}
