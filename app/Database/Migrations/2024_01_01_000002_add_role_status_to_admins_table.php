<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleStatusToAdminsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admins', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'Admin',
                'after'      => 'password',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => 'Active',
                'after'      => 'role',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admins', ['role', 'status']);
    }
}