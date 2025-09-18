<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Ahmad Rizwan', 'specialist' => 'Dokter Gigi', 'image' => 'dokter-gigi.png'],
            ['name' => 'Dr. Farel Mobile', 'specialist' => 'Psikologi Anak', 'image' => 'dokter-anak.png'],
            ['name' => 'Dr. Aditu', 'specialist' => 'Anestesi', 'image' => 'dokter-anestesi.png'],
            ['name' => 'Dr. Syarif', 'specialist' => 'Syaraf', 'image' => 'dokter-syaraf.png'],
            ['name' => 'Dr. Fitri', 'specialist' => 'Kandungan', 'image' => 'dokter-kandungan.png'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
