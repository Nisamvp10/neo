<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ExtendProductManagementFields extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('product_management')) {
            $pmColumns = [
                'seo_keywords' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'seo_description',
                ],
                'features_benefits' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                    'after' => 'description',
                ],
                'offer_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'price_offer_type',
                ],
                'offer_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'fixed',
                    'after'      => 'offer_enabled',
                ],
                'offer_value' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                    'after'      => 'offer_type',
                ],
                'offer_price' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                    'after'      => 'offer_value',
                ],
                'discount_percentage' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0.00,
                    'after'      => 'offer_price',
                ],
                'offer_start_date' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'discount_percentage',
                ],
                'offer_end_date' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'offer_start_date',
                ],
            ];

            $toAdd = [];
            foreach ($pmColumns as $col => $def) {
                if (!$this->db->fieldExists($col, 'product_management')) {
                    $toAdd[$col] = $def;
                }
            }
            if (!empty($toAdd)) {
                $this->forge->addColumn('product_management', $toAdd);
            }
        }

        $snapshotCols = [
            'variant_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'variant_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'regular_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'offer_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'discount_percentage' => [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'null'       => true,
            ],
            'installation_charge' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
        ];

        foreach (['cart_items', 'customer_orders_items'] as $tbl) {
            if ($this->db->tableExists($tbl)) {
                $addCols = [];
                foreach ($snapshotCols as $col => $def) {
                    if (!$this->db->fieldExists($col, $tbl)) {
                        $addCols[$col] = $def;
                    }
                }
                if (!empty($addCols)) {
                    $this->forge->addColumn($tbl, $addCols);
                }
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('product_management')) {
            foreach (['seo_keywords', 'features_benefits', 'offer_enabled', 'offer_type', 'offer_value', 'offer_price', 'discount_percentage', 'offer_start_date', 'offer_end_date'] as $col) {
                if ($this->db->fieldExists($col, 'product_management')) {
                    $this->forge->dropColumn('product_management', $col);
                }
            }
        }
        foreach (['cart_items', 'customer_orders_items'] as $tbl) {
            if ($this->db->tableExists($tbl)) {
                foreach (['variant_id', 'variant_name', 'regular_price', 'offer_price', 'discount_percentage', 'installation_charge'] as $col) {
                    if ($this->db->fieldExists($col, $tbl)) {
                        $this->forge->dropColumn($tbl, $col);
                    }
                }
            }
        }
    }
}
