<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'Admin',
            'status' => 'Active',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('admins')->insert($data);
    }
}