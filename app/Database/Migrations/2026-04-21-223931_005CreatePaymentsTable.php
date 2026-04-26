<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        // Check if table exists first
        if (!$this->db->tableExists('payments')) {
            
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'customer_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                ],
                'container_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                    'null' => true,
                ],
                'cargo_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'amount_paid' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,2',
                ],
                'payment_date' => [
                    'type' => 'DATE',
                ],
                'payment_method' => [
                    'type' => 'ENUM',
                    'constraint' => ['CASH', 'BANK TRANSFER', 'CHECK', 'MOBILE MONEY'],
                    'default' => 'CASH',
                ],
                'reference_no' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'received_by' => [
                    'type' => 'INT',
                    'unsigned' => true,
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            
            $this->forge->addKey('id', true);
            $this->forge->addKey('customer_id');
            $this->forge->addKey('container_id');
            $this->forge->addKey('cargo_id');
            $this->forge->createTable('payments');
            
            // Add foreign keys after table creation
            $this->db->query("ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            $this->db->query("ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_container` FOREIGN KEY (`container_id`) REFERENCES `containers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            $this->db->query("ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_cargo` FOREIGN KEY (`cargo_id`) REFERENCES `cargo_items`(`id`) ON DELETE SET NULL ON UPDATE CASCADE");
        }
    }

    public function down()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->forge->dropTable('payments', true);
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
    }
}