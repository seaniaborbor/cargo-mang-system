<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContainersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'container_no' => ['type' => 'VARCHAR', 'constraint' => 50],
            'seal_no' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'loading_date' => ['type' => 'DATE'],
            'eta' => ['type' => 'DATE'],
            'consignee_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'tel' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'destination' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'MONROVIA'],
            'status' => ['type' => 'ENUM', 'constraint' => ['LOADING', 'IN TRANSIT', 'ARRIVED', 'DELIVERED', 'DEPARTED'], 'default' => 'LOADING'],
            'total_cbm' => ['type' => 'DECIMAL', 'constraint' => '10,3', 'default' => 0.000],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'created_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('container_no');
        $this->forge->addKey('status');
        $this->forge->createTable('containers');
    }

    public function down()
    {
        $this->forge->dropTable('containers');
    }
}