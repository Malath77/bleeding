<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = Admin::create([
            'name' => 'Admin Admin',
            'username' => 'admin',
            'phone' => '0512345678',
            'email' => 'admin@email.com',
            'password' => bcrypt('Asd@khalid1'),
            'role_id' => '1',
        ]);
    }
}
