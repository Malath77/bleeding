<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Radiologist;

class CreateRadiologistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $radiologist = Radiologist::create([
            'name' => 'Radiologist 1',
            'username' => 'radiologist1',
            'phone' => '0512333648',
            'email' => 'Radiologist1@email.com',
            // 'speciality' => 'spec 1',
            // 'subspeciality' => 'sub spec 1',
            'password' => bcrypt('Asd@khalid1'),
            'role_id' => '3',
        ]);
    }
}
