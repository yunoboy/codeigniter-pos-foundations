<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * TFA3: adds the avatar column to databases that were created before it existed.
 */
class AddAvatarToUsers extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('avatar', 'users')) {
            return;
        }

        $this->forge->addColumn('users', [
            'avatar' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'full_name',
            ],
        ]);
    }

    public function down()
    {
        // The avatar column is part of the users table created by CreateUsersTable.
    }
}
