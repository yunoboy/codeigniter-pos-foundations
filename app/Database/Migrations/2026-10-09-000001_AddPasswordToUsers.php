<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * TFA4: adds the password column to databases that were created before it existed.
 * Existing accounts get the hashed default password "password".
 */
class AddPasswordToUsers extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('password', 'users')) {
            return;
        }

        $this->forge->addColumn('users', [
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'username',
            ],
        ]);

        $this->db->table('users')->update([
            'password' => password_hash('password', PASSWORD_DEFAULT),
        ]);

        $this->forge->modifyColumn('users', [
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        // The password column is part of the users table created by CreateUsersTable.
    }
}
