<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Teknologi',
            'Sosial',
            'Seminar',
            'Workshop',
            'Desain',
            'UI/UX',
            'Lomba',
            'Beasiswa',
            'Organisasi',
            'Coding',
            'Cyber',
            'Programming',
            'Developer',
            'IoT',
            'Karir',
            'Nasional',
            'Cybersecurity',
            'Multimedia',
            'AI',
            'Machine Learning',
            'Bootcamp',
            'Sertifikasi',
            'Bisnis',
            'Data Science',
            'Digital',
            'Politik',
            'Pengembangan Diri',
        ];

        foreach ($tags as $name) {
        Tag::firstOrCreate(['name' => $name,]);
        }
    }
}
