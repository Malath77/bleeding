<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\patient;

class CreatePatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $patient = Patient::create([
            'name' => 'Pacient 1',
            'midical_id' => '44444',
            'nid' => '1122334455',
            'birthdate' => '2000-04-03',
            'tall' => '170',
            'wieght' => '79',
            'blood' => 'A+',
            'gender' => 'male',
            'address' => 'Jeddah',
            'phone' => '0512333648',
            'email' => 'pacient1@email.com',
            'role_id' => '4',
        ]);
    }
}
