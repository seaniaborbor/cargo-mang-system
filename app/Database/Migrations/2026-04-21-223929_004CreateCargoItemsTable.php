<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCargoItemsTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('cargo_items')) {
            
            $this->db->query('SET FOREIGN_KEY_CHECKS=0');
            
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'cargo_no' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'comment' => 'Manually entered from client log (e.g., 89193, 89374)',
                ],
                'container_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                ],
                'customer_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                ],
                'description' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'quantity' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'comment' => 'e.g., 6B, 5CTN, 10PCS',
                ],
                'cbm' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,3',
                    'default' => 0.000,
                ],
                'total_cbm' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,3',
                    'default' => 0.000,
                ],
                'total_usd' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,2',
                    'default' => 0.00,
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['PENDING', 'SHIPPED', 'ARRIVED', 'DELIVERED', 'RECEIVED'],
                    'default' => 'PENDING',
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
            
            // Composite unique key: cargo_no must be unique per container
            $this->forge->addKey(['container_id', 'cargo_no'], false, true, 'unique_cargo_per_container');
            
            $this->forge->addKey('container_id');
            $this->forge->addKey('customer_id');
            $this->forge->createTable('cargo_items');
            
            $this->db->query("ALTER TABLE `cargo_items` 
                ADD CONSTRAINT `fk_cargo_items_container` 
                FOREIGN KEY (`container_id`) REFERENCES `containers`(`id`) 
                ON DELETE CASCADE ON UPDATE CASCADE");
            
            $this->db->query("ALTER TABLE `cargo_items` 
                ADD CONSTRAINT `fk_cargo_items_customer` 
                FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) 
                ON DELETE CASCADE ON UPDATE CASCADE");
            
            $this->db->query('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    public function down()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->forge->dropTable('cargo_items', true);
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
    }
}