<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'setting_key' => ['type' => 'VARCHAR', 'constraint' => 100],
            'setting_value' => ['type' => 'TEXT', 'null' => true],
            'setting_type' => ['type' => 'ENUM', 'constraint' => ['text', 'number', 'boolean', 'json'], 'default' => 'text'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->createTable('settings');
        
        $this->db->query("INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`) VALUES
            ('company_name', 'Shipping Cargo Management System', 'text'),
            ('currency', 'USD', 'text'),
            ('cbm_rate', '270', 'number'),
            ('backup_auto', '1', 'boolean')");
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}