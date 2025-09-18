<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Siti Aminah',
                'photo' => 'testi1.jpg',
                'message' => 'Pelayanan di NaturaMedika sangat memuaskan!',
                'rating' => 5,
            ],
            [
                'name' => 'Budi Santoso',
                'photo' => 'testi2.jpg',
                'message' => 'Dokternya ramah dan profesional.',
                'rating' => 4,
            ],
            [
                'name' => 'Dewi Lestari',
                'photo' => 'testi3.jpg',
                'message' => 'Fasilitasnya lengkap dan nyaman.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testi) {
            Testimonial::create($testi);
        }
    }
}
