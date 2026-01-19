<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class CreateDoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $doctor = Doctor::create([
            'name' => 'Doctor 1',
            'username' => 'doctor1',
            'phone' => '0512333648',
            'email' => 'doctor1@email.com',
            // 'speciality' => 'spec 1',
            // 'subspeciality' => 'sub spec 1',
            'password' => bcrypt('Asd@khalid1'),
            'role_id' => '2',
        ]);
    }
}
