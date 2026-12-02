<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Tag;

class EventTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventTags = [

            // KSM Veterantech
            'Tech For Society' => ['Teknologi', 'Seminar', 'Nasional'],
            'Study Club Public' => ['Teknologi', 'Workshop', 'Developer', 'Bootcamp'],
            'OpenLab' => ['Teknologi', 'Workshop', 'Developer'],
            'Career Hub' => ['Karir', 'Teknologi', 'Seminar'],
            'Lombakan' => ['Coding', 'Lomba', 'Teknologi', 'Bootcamp'],
            'Tech Competition' => ['Coding', 'Lomba', 'Teknologi', 'Nasional'],

            // KSM Multimedia
            'Pelatihan Desain Grafis' => ['Desain', 'Workshop', 'Multimedia'],
            'Multimedia In Action' => ['Multimedia', 'Lomba', 'Nasional'],
            'Workshop Game Development' => ['Developer', 'Programming', 'Workshop'],
            'UI/UX Design Workshop' => ['UI/UX', 'Desain', 'Workshop'],
            'Digital Poster Competition' => ['Desain', 'Lomba', 'Multimedia'],

            // KSM CyberSecurity
            'Cyber Security Awareness' => ['Cybersecurity', 'Teknologi', 'Seminar'],
            'Web Security Workshop' => ['Cybersecurity', 'Developer', 'Workshop'],
            'Digital Privacy Seminar' => ['Cybersecurity', 'Seminar', 'Teknologi'],
            'Cybersecurity Fundamentals' => ['Cybersecurity', 'Cyber', 'Teknologi', 'Workshop'],

            // KSM IOT
            'Workshop Internet of Things' => ['IoT', 'Teknologi', 'Workshop'],
            'IoT Smart Home Workshop' => ['IoT', 'Teknologi', 'Workshop'],
            'Arduino Basic Class' => ['IoT', 'Programming', 'Workshop'],
            'IoT Project Exhibition' => ['IoT', 'Teknologi', 'Developer'],

            // BEM-Fik
            'Seminar Nasional Mahasiswa' => ['Seminar', 'Nasional', 'Organisasi'],
            'Company Visit to Astra Indonesia' => ['Karir', 'Bisnis', 'Seminar'],
            'CSS x FIK FAIR' => ['Sosial', 'Organisasi'],
            'Seminar For Young Entrepreneurship' => ['Bisnis', 'Karir', 'Seminar'],
            'Satu Karsa' => ['Sosial', 'Organisasi'],
            'POINTER 2026' => ['Workshop', 'Teknologi', 'Developer', 'Bootcamp'],
            'Webinar Karikatur' => ['Seminar', 'Organisasi'],
            'Talkshow Sekolah Kastrat' => ['Seminar', 'Organisasi'],
            'Computer Get Ready' => ['Organisasi', 'Teknologi', 'Seminar'],
            'Gelaran Apresiasi Karya Seni' => ['Multimedia', 'Desain', 'Sosial'],

            // HIMA S1 Sistem Informasi
            'Open Recruitment HIMA S1 SI' => ['Organisasi', 'Karir'],
            'Workshop Business Process Modeling' => ['Workshop', 'Teknologi', 'Bisnis'],
            'Data Analytics for Students' => ['Data Science', 'Teknologi', 'Seminar'],
            'Information Systems Case Competition' => ['Lomba', 'Teknologi', 'Nasional'],
            'Study Session: ERP Fundamentals' => ['Teknologi', 'Bisnis', 'Workshop'],

            // HIMA Informatika
            'Coding Competition' => ['Coding', 'Programming', 'Lomba', 'Nasional'],
            'Open Recruitment HIMA Informatika FIK UPNVJ' => ['Organisasi', 'Karir'],
            'Grand Informatics Tournament' => ['Lomba', 'Coding', 'Organisasi'],
            'Company Sharing Session' => ['Karir', 'Teknologi', 'Seminar'],

            // HIMA D3 Sistem Informasi
            'Sharing Session Teknologi' => ['Teknologi', 'Seminar'],
            'Open Recruitment HIMA D3 Sistem Informasi FIK UPNVJ' => ['Organisasi', 'Karir'],
            'Market Day HIMA D3 SI' => ['Bisnis', 'Organisasi'],
            'Webinar PILAR' => ['Seminar', 'Teknologi', 'Organisasi'],
        ];

        foreach ($eventTags as $eventTitle => $tagNames) {

            $event = Event::where('title', $eventTitle)->firstOrFail();

            $tagIds = Tag::whereIn('name', $tagNames)
                ->pluck('id')
                ->toArray();

            $event->tags()->syncWithoutDetaching($tagIds);
        }
    }
}
