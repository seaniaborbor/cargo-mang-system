<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfilePictureToUsers extends Migration
{
    public function up()
    {
        // Check if column exists first
        if (!$this->db->fieldExists('profile_picture', 'users')) {
            $this->forge->addColumn('users', [
                'profile_picture' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                    'default' => null,
                    'after' => 'email'
                ]
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('profile_picture', 'users')) {
            $this->forge->dropColumn('users', 'profile_picture');
        }
    }
}