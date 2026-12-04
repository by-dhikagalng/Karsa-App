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
            'Tech For Society' => ['Teknologi', 'Nasional'],
            'Study Club Public' => ['Teknologi', 'Developer', 'Bootcamp'],
            'OpenLab' => ['Teknologi', 'Developer', 'Karir'],
            'Career Hub' => ['Karir', 'Teknologi'],
            'Lombakan' => ['Coding', 'Lomba', 'Teknologi', 'Bootcamp'],
            'Tech Competition' => ['Coding', 'Teknologi', 'Nasional', 'Programming'],

            // KSM Multimedia
            'Pelatihan Desain Grafis' => ['Desain', 'Multimedia', 'Teknologi'],
            'Multimedia In Action' => ['Multimedia', 'Nasional', 'UI/UX','Programming', 'Coding'],
            'Workshop Game Development' => ['Developer', 'Programming'],
            'UI/UX Design Workshop' => ['UI/UX', 'Desain', 'Teknologi'],
            'Digital Poster Competition' => ['Desain', 'Multimedia', 'Teknologi'],

            // KSM CyberSecurity
            'Cyber Security Awareness' => ['Cybersecurity', 'Teknologi', 'Bootcamp'],
            'Web Security Workshop' => ['Cybersecurity', 'Developer', 'Programming', 'Teknologi'],
            'Digital Privacy Seminar' => ['Cybersecurity', 'Teknologi'],
            'Cybersecurity Fundamentals' => ['Cybersecurity', 'Cyber', 'Teknologi'],

            // KSM IOT
            'Workshop Internet of Things' => ['IoT', 'Teknologi', 'Digital'],
            'IoT Smart Home Workshop' => ['IoT', 'Teknologi', 'Digital'],
            'Arduino Basic Class' => ['IoT', 'Programming', 'Teknologi', 'Developer'],
            'IoT Project Exhibition' => ['IoT', 'Teknologi', 'Developer'],

            // BEM-Fik
            'Seminar Nasional Mahasiswa' => ['Nasional', 'Organisasi'],
            'Company Visit to Astra Indonesia' => ['Karir', 'Bisnis', 'Sertifikasi'],
            'CSS x FIK FAIR' => ['Sosial', 'Organisasi'],
            'Seminar For Young Entrepreneurship' => ['Bisnis', 'Karir'],
            'Satu Karsa' => ['Sosial', 'Organisasi'],
            'POINTER 2026' => ['Teknologi', 'Developer', 'Bootcamp', 'Sertifikasi'],
            'Webinar Karikatur' => ['Organisasi', 'Nasional'],
            'Talkshow Sekolah Kastrat' => ['Organisasi', 'Politik'],
            'Computer Get Ready' => ['Organisasi', 'Teknologi', 'Digital'],
            'Gelaran Apresiasi Karya Seni' => ['Multimedia', 'Desain', 'Sosial'],

            // HIMA S1 Sistem Informasi
            'Open Recruitment HIMA S1 SI' => ['Organisasi', 'Karir'],
            'Workshop Business Process Modeling' => ['Teknologi', 'Bisnis', 'Digital'],
            'Data Analytics for Students' => ['Data Science', 'Teknologi'],
            'Information Systems Case Competition' => ['Teknologi', 'Nasional'],
            'Study Session: ERP Fundamentals' => ['Teknologi', 'Bisnis'],

            // HIMA Informatika
            'Coding Competition' => ['Coding', 'Programming', 'Nasional', 'Developer'],
            'Open Recruitment HIMA Informatika FIK UPNVJ' => ['Organisasi', 'Karir'],
            'Grand Informatics Tournament' => ['Coding', 'Organisasi'],
            'Company Sharing Session' => ['Karir', 'Teknologi', 'Pengembangan Diri'],

            // HIMA D3 Sistem Informasi
            'Sharing Session Teknologi' => ['Teknologi', 'Digital'],
            'Open Recruitment HIMA D3 Sistem Informasi FIK UPNVJ' => ['Organisasi', 'Karir', 'Pengembangan Diri'],
            'Market Day HIMA D3 SI' => ['Bisnis', 'Organisasi'],
            'Webinar PILAR' => ['Teknologi', 'Organisasi', 'Digital'],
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
