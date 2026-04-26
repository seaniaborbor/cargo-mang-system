<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCargoPricingTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('cargo_pricing')) {
            
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'cargo_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                ],
                'unit_price_usd' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,3',
                    'default' => 0.000,
                ],
                'amount_usd' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,2',
                    'default' => 0.00,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            
            $this->forge->addKey('id', true);
            $this->forge->addKey('cargo_id');
            $this->forge->addForeignKey('cargo_id', 'cargo_items', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('cargo_pricing');
        }
    }

    public function down()
    {
        $this->forge->dropTable('cargo_pricing', true);
    }
}