<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Organization;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [

            // =======
            // KSM VETECH
            // =======

            [ // KSM Vtech 1
                'organization' => 'KSM Veterantech',
                'title' => 'Tech For Society',
                'category' => 'seminar_workshop',
                'description' => 'Seminar untuk pembelajaran teknologi umum & dasar kepada masyarakat umum.',
                'location' => 'Auditorium BTI',
                'days_to_event' => 14,
                'days_to_deadline' => 10,
                'registration_url' => 'https://example.com/register/TFS',
            ],
            
            [ // Data KSM Vtech 2
                'organization' => 'KSM Veterantech',
                'title' => 'Study Club Public',
                'category' => 'seminar_workshop',
                'description' => 'Sesi pembelajaran dengan mentor professional di bidang lingkup teknologi.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 20,
                'days_to_deadline' => 14,
                'registration_url' => 'https://example.com/register/SCP',
            ],

            [ // Data KSM Vtech 3
                'organization' => 'KSM Veterantech',
                'title' => 'OpenLab',
                'category' => 'seminar_workshop',
                'description' => 'Sesi talkshow dan workshop dengan professional di bidang IT.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 30,
                'days_to_deadline' => 20,
                'registration_url' => 'https://example.com/register/OpenLab',
            ],

            [ // Data KSM Vtech 4
                'organization' => 'KSM Veterantech',
                'title' => 'Career Hub',
                'category' => 'seminar_workshop',
                'description' => 'Sesi mentoring untuk mempersiapkan ke jenjang karir dunia industri dengan professional.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 25,
                'days_to_deadline' => 18,
                'registration_url' => 'https://example.com/register/CareerHub',
            ],

            [ // Data KSM Vtech 5
                'organization' => 'KSM Veterantech',
                'title' => 'Lombakan',
                'category' => 'seminar_workshop',
                'description' => 'Sesi inkubasi dan pembelajaran persiapan GEMASTIK dengan mentor professional.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 40,
                'days_to_deadline' => 30,
                'registration_url' => 'https://example.com/register/Lombakan',
            ],

            [ // Data KSM Vtech 6
                'organization' => 'KSM Veterantech',
                'title' => 'Tech Competition',
                'category' => 'lomba',
                'description' => 'Kompetisi terbuka untuk seluruh mahasiswa ilmu komputer di seluruh Indonesia di bidang teknologi dengan berbagai macam bidang perlombaan.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 38,
                'days_to_deadline' => 28,
                'registration_url' => 'https://example.com/register/TechCompetition',
            ],

            // =======
            // KSM MULMED
            // =======

            [ // Data KSM Mulmed 1
                'organization' => 'KSM Multimedia',
                'title' => 'Pelatihan Desain Grafis',
                'category' => 'seminar_workshop',
                'description' => 'Pelatihan dasar desain grafis untuk mahasiswa UPNVJ.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 17,
                'days_to_deadline' => 12,
                'registration_url' => 'https://example.com/register/desain',
            ],

            [ // Data KSM Mulmed 2
                'organization' => 'KSM Multimedia',
                'title' => 'Multimedia In Action',
                'category' => 'lomba',
                'description' => 'Kompetisi terbuka untuk Mahasiswa ilmu komputer di Indonesia dengan berbagai macam bidang perlombaan di teknologi',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 40,
                'days_to_deadline' => 30,
                'registration_url' => 'https://example.com/register/MIA',
            ],

            [ // Data KSM Mulmed 3
                'organization' => 'KSM Multimedia',
                'title' => 'Workshop Game Development',
                'category' => 'seminar_workshop',
                'description' => 'Pelatihan dasar Game Development untuk mahasiswa FIK UPNVJ.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 36,
                'days_to_deadline' => 26,
                'registration_url' => 'https://example.com/register/GameDev',
            ],

            [ // Data KSM Mulmed 4
                'organization' => 'KSM Multimedia',
                'title' => 'UI/UX Design Workshop',
                'category' => 'seminar_workshop',
                'description' => 'Workshop pengenalan user interface dan user experience untuk pengembangan aplikasi digital, terbuka seluruh mahasiswa UPNVJ',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 44,
                'days_to_deadline' => 30,
                'registration_url' => 'https://example.com/register/uiux',
            ],

            [ // Data KSM Mulmed 5
                'organization' => 'KSM Multimedia',
                'title' => 'Digital Poster Competition',
                'category' => 'lomba',
                'description' => 'Kompetisi desain poster digital dengan tema kreativitas mahasiswa dan teknologi, terbuka untuk seluruh mahasiswa di Indonesia.',
                'location' => 'Online',
                'days_to_event' => 36,
                'days_to_deadline' => 24,
                'registration_url' => 'https://example.com/register/poster',
            ],

            // =======
            // KSM CYBERSECURITY
            // =======

            [ // Data KSM CyberSec 1
                'organization' => 'KSM CyberSecurity',
                'title' => 'Cyber Security Awareness',
                'category' => 'seminar_workshop',
                'description' => 'Seminar mengenai keamanan digital dan kesadaran terhadap ancaman siber.',
                'location' => 'Auditorium BTI',
                'days_to_event' => 20,
                'days_to_deadline' => 15,
                'registration_url' => 'https://example.com/register/cyber',
            ],

            [ // Data KSM CyberSec 2
                'organization' => 'KSM CyberSecurity',
                'title' => 'Web Security Workshop',
                'category' => 'seminar_workshop',
                'description' => 'Workshop pengenalan konsep keamanan aplikasi web dan praktik pengamanan dasar.',
                'location' => 'Online',
                'days_to_event' => 36,
                'days_to_deadline' => 30,
                'registration_url' => 'https://example.com/register/websecurity',
            ],

            [ // Data KSM CyberSec 3
                'organization' => 'KSM CyberSecurity',
                'title' => 'Digital Privacy Seminar',
                'category' => 'seminar_workshop',
                'description' => 'Seminar mengenai privasi digital, perlindungan data pribadi, dan keamanan aktivitas daring.',
                'location' => 'Online',
                'days_to_event' => 43,
                'days_to_deadline' => 36,
                'registration_url' => 'https://example.com/register/privacy',
            ],

            [ // Data KSM CyberSec 4
                'organization' => 'KSM CyberSecurity',
                'title' => 'Cybersecurity Fundamentals',
                'category' => 'seminar_workshop',
                'description' => 'Kelas pengenalan dasar keamanan siber untuk mahasiswa yang ingin mempelajari bidang cybersecurity.',
                'location' => 'Auditorium BTI',
                'days_to_event' => 50,
                'days_to_deadline' => 43,
                'registration_url' => 'https://example.com/register/cyberfundamental',
            ],

            // =======
            // KSM IOT
            // =======

            [ // Data KSM IOT 1
                'organization' => 'KSM IOT',
                'title' => 'Workshop Internet of Things',
                'category' => 'seminar_workshop',
                'description' => 'Workshop pengenalan teknologi Internet of Things untuk mahasiswa FIK UPNVJ.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 12,
                'days_to_deadline' => 8,
                'registration_url' => 'https://example.com/register/iot',
            ],

            [ // Data KSM IOT 2
                'organization' => 'KSM IOT',
                'title' => 'IoT Smart Home Workshop',
                'category' => 'seminar_workshop',
                'description' => 'Workshop pembuatan konsep smart home menggunakan perangkat Internet of Things.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 25,
                'days_to_deadline' => 19,
                'registration_url' => 'https://example.com/register/smarthome',
            ],

            [ // Data KSM IOT 3
                'organization' => 'KSM IOT',
                'title' => 'Arduino Basic Class',
                'category' => 'seminar_workshop',
                'description' => 'Kelas dasar penggunaan Arduino dan sensor untuk membuat perangkat sederhana berbasis IoT.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 33,
                'days_to_deadline' => 26,
                'registration_url' => 'https://example.com/register/arduino',
            ],

            [ // Data KSM IOT 4
                'organization' => 'KSM IOT',
                'title' => 'IoT Project Exhibition',
                'category' => 'seminar_workshop',
                'description' => 'Pameran proyek Internet of Things yang dikembangkan oleh mahasiswa.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 47,
                'days_to_deadline' => 40,
                'registration_url' => 'https://example.com/register/iotexhibition',
            ],

            // =======
            // BEM FIK
            // =======

            [ // Data BEMF-ik 1
                'organization' => 'BEM-Fik',
                'title' => 'Seminar Nasional Mahasiswa',
                'category' => 'seminar_workshop',
                'description' => 'Seminar nasional yang terbuka untuk mahasiswa UPNVJ.',
                'location' => 'Auditorium BTI',
                'days_to_event' => 25,
                'days_to_deadline' => 20,
                'registration_url' => 'https://example.com/register/seminar',
            ],

            [ // Data BEMF-ik 2
                'organization' => 'BEM-Fik',
                'title' => 'Company Visit to Astra Indonesia',
                'category' => 'seminar_workshop',
                'description' => 'Pelaksanaan Company Visit ke Astra Indonesia dengan Seminar dan Workshop From Professionals!',
                'location' => 'Astra Indonesia',
                'days_to_event' => 14,
                'days_to_deadline' => 10,
                'registration_url' => 'https://example.com/register/COMPVISASTRA',
            ],

            [ // Data BEMF-ik 3
                'organization' => 'BEM-Fik',
                'title' => 'CSS x FIK FAIR',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pelaksanaan Kegiatan berbagi dan santunan kepada salah satu panti / rumah dhuafa.',
                'location' => 'Taman Margasatwa Ragunan',
                'days_to_event' => 20,
                'days_to_deadline' => 14,
                'registration_url' => 'https://example.com/register/CSSxFIKFAIR',
            ],

            [ // Data BEMF-ik 4
                'organization' => 'BEM-Fik',
                'title' => 'Seminar For Young Entrepreneurship',
                'category' => 'seminar_workshop',
                'description' => 'Pelaksanaan seminar dan sharing session mengenai bisnis dan mahasiswa yang mau memulai bisnis!',
                'location' => 'Auditorium BTI',
                'days_to_event' => 5,
                'days_to_deadline' => 1,
                'registration_url' => 'https://example.com/register/FYP',
            ],

            [ // Data BEMF-ik 5
                'organization' => 'BEM-Fik',
                'title' => 'Satu Karsa',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pelaksanaan donor darah dalam rangka membantu Palang Merah Indonesia dan mewujudkan kesehatan melalui donor darah.',
                'location' => 'Aula Bersama Gedung Dr Soetomo UPNVJ',
                'days_to_event' => 12,
                'days_to_deadline' => 7,
                'registration_url' => 'https://example.com/register/satukarsa',
            ],

            [ // Data BEMF-ik 6
                'organization' => 'BEM-Fik',
                'title' => 'POINTER 2026',
                'category' => 'seminar_workshop',
                'description' => 'Program Webinar dan Workshop "Program Intensive Learning" bidang teknologi dengan narasumber kompeten.',
                'location' => 'Online',
                'days_to_event' => 7,
                'days_to_deadline' => 2,
                'registration_url' => 'https://example.com/register/POINTER',
            ],

            [ // Data BEMF-ik 7
                'organization' => 'BEM-Fik',
                'title' => 'Webinar Karikatur',
                'category' => 'seminar_workshop',
                'description' => 'Program Webinar dan Sharing Session untuk mendukung mahasiswa yang sedang PKM (Program Kreativitas Mahasiswa)',
                'location' => 'Online',
                'days_to_event' => 16,
                'days_to_deadline' => 9,
                'registration_url' => 'https://example.com/register/Karikatur',
            ],

            [ // Data BEMF-ik 8
                'organization' => 'BEM-Fik',
                'title' => 'Talkshow Sekolah Kastrat',
                'category' => 'seminar_workshop',
                'description' => 'Program Webinar dan Talkshow dari Advokasi untuk menanamkan karakter berpikir kritis dan implementasi nilai fungsi kastrat dalam kehidupan mahasiswa.',
                'location' => 'Online',
                'days_to_event' => 5,
                'days_to_deadline' => 1,
                'registration_url' => 'https://example.com/register/Kastrat',
            ],

            [ // Data BEMF-ik 9
                'organization' => 'BEM-Fik',
                'title' => 'Computer Get Ready',
                'category' => 'seminar_workshop',
                'description' => 'Program sarana pengenalan Kelompok Studi Mahasiswa (KSM) dan BSO di lingkup Fakultas Ilmu Komputer kepada Mahasiswa baru angkatan 2026.',
                'location' => 'Auditorium Bhinneka Tunggal Ika UPNVJ',
                'days_to_event' => 7,
                'days_to_deadline' => 2,
                'registration_url' => 'https://example.com/register/CGR',
            ],

             [ // Data BEMF-ik 10
                'organization' => 'BEM-Fik',
                'title' => 'Gelaran Apresiasi Karya Seni',
                'category' => 'beasiswa_lainnya',
                'description' => 'Program penyediaan wadah bagi Mahasiswa untuk mengekspresikan seni, budaya, dan kreativitas',
                'location' => 'Plaza UPNVJ',
                'days_to_event' => 17,
                'days_to_deadline' => 10,
                'registration_url' => 'https://example.com/register/GELARAKSA',
            ],

            // =======
            // HIMA S1 SISFOR
            // =======

            [ // Data HIMA S1 Sisfor 1
                'organization' => 'HIMA S1 Sistem Informasi',
                'title' => 'Open Recruitment HIMA S1 SI',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pembukaan registrasi organisasi HIMA S1 Sistem Informasi untuk mahasiswa S1 Sistem Informasi FIK UPNVJ.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 10,
                'days_to_deadline' => 3,
                'registration_url' => 'https://example.com/register/OPRECHIMAS1SI',
            ],

            [ // Data HIMA S1 Sisfor 2
                'organization' => 'HIMA S1 Sistem Informasi',
                'title' => 'Workshop Business Process Modeling',
                'category' => 'seminar_workshop',
                'description' => 'Workshop pemodelan proses bisnis menggunakan pendekatan BPMN untuk mahasiswa Sistem Informasi.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 22,
                'days_to_deadline' => 16,
                'registration_url' => 'https://example.com/register/BPMN',
            ],

            [ // Data HIMA S1 Sisfor 3
                'organization' => 'HIMA S1 Sistem Informasi',
                'title' => 'Data Analytics for Students',
                'category' => 'seminar_workshop',
                'description' => 'Seminar pengenalan analisis data dan pemanfaatannya dalam Decision Support System (DSS) pengambilan keputusan.',
                'location' => 'Online',
                'days_to_event' => 34,
                'days_to_deadline' => 27,
                'registration_url' => 'https://example.com/register/Data',
            ],

            [ // Data HIMA S1 Sisfor 4
                'organization' => 'HIMA S1 Sistem Informasi',
                'title' => 'Information Systems Case Competition',
                'category' => 'lomba',
                'description' => 'Kompetisi terbuka umum untuk selurub mahasiswa Sistem Informasi untuk menguji kemampuan analisis dan pemecahan masalah mahasiswa.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 46,
                'days_to_deadline' => 38,
                'registration_url' => 'https://example.com/register/ISCase',
            ],

            [ // Data HIMA S1 Sisfor 5
                'organization' => 'HIMA S1 Sistem Informasi',
                'title' => 'Study Session: ERP Fundamentals',
                'category' => 'seminar_workshop',
                'description' => 'Sesi pembelajaran bersama professional mengenai konsep dasar Enterprise Resource Planning dan penerapannya dalam organisasi, industri, dan perusahaan.',
                'location' => 'Online',
                'days_to_event' => 55,
                'days_to_deadline' => 48,
                'registration_url' => 'https://example.com/register/ERP',
            ],


            // =======
            // HIMA INFORMATIKA
            // =======

            [ // Data Hima IF 1
                'organization' => 'HIMA Informatika',
                'title' => 'Coding Competition',
                'category' => 'lomba',
                'description' => 'Kompetisi pemrograman untuk mahasiswa umum seluruh universitas di-Indonesia.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 5,
                'days_to_deadline' => -2,
                'registration_url' => 'https://example.com/register/coding',
            ],

            [ // Data Hima IF 2
                'organization' => 'HIMA Informatika',
                'title' => 'Open Recruitment HIMA Informatika FIK UPNVJ',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pembukaan registrasi organisasi HIMA S1 Informatika untuk mahasiswa S1 Informatika FIK UPNVJ.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 22,
                'days_to_deadline' => 20,
                'registration_url' => 'https://example.com/register/OPRECHIMAIF',
            ],

            [ // Data Hima IF 3
                'organization' => 'HIMA Informatika',
                'title' => 'Grand Informatics Tournament',
                'category' => 'lomba',
                'description' => 'Lomba kompetensi non akademik terbuka bagi seluruh Mahasiswa Informatika (Mobile Legends, Valorant, Futsal, dan Unjuk Bakat)',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 24,
                'days_to_deadline' => 14,
                'registration_url' => 'https://example.com/register/GIT',
            ],

            [ // Data Hima IF 4
                'organization' => 'HIMA Informatika',
                'title' => 'Company Sharing Session',
                'category' => 'seminar_workshop',
                'description' => 'Kunjungan Industri menuju perusahaan IT untuk menambah wawasan teknologi yang diterapkan pada standar industri IT.',
                'location' => 'TBA',
                'days_to_event' => 50,
                'days_to_deadline' => 40,
                'registration_url' => 'https://example.com/register/COMPASS',
            ],

            // =======
            // HIMA D3SI
            // =======

            [ // Data Hima D3 SI 1
                'organization' => 'HIMA D3 Sistem Informasi',
                'title' => 'Sharing Session Teknologi',
                'category' => 'seminar_workshop',
                'description' => 'Sharing session mengenai perkembangan teknologi dan pengalaman mahasiswa FIK UPNVJ.',
                'location' => 'Lab Komputer FIK',
                'days_to_event' => 18,
                'days_to_deadline' => 13,
                'registration_url' => 'https://example.com/register/sharing',
            ],

            [ // Data Hima D3 SI 2
                'organization' => 'HIMA D3 Sistem Informasi',
                'title' => 'Open Recruitment HIMA D3 Sistem Informasi FIK UPNVJ',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pembukaan registrasi organisasi HIMA D3 Sistem Informasi untuk mahasiswa D3 Sistem Informasi FIK UPNVJ.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 18,
                'days_to_deadline' => 15,
                'registration_url' => 'https://example.com/register/OPRECHIMAD3SI',
            ],

            [ // Data Hima D3 SI 3
                'organization' => 'HIMA D3 Sistem Informasi',
                'title' => 'Market Day HIMA D3 SI',
                'category' => 'beasiswa_lainnya',
                'description' => 'Pembukaan tenant dan booth untuk mendukung aktivitas wirausaha Mahasisw FIK di lingkungan kampus.',
                'location' => 'FIK UPNVJ',
                'days_to_event' => 34,
                'days_to_deadline' => 27,
                'registration_url' => 'https://example.com/register/MarketDay',
            ],

            [ // Data Hima D3 SI 4
                'organization' => 'HIMA D3 Sistem Informasi',
                'title' => 'Webinar PILAR',
                'category' => 'seminar_workshop',
                'description' => 'Sesi webinar bimbingan untuk Mahasiswa D3 Sistem Informasi untuk mengenal lebih jauh dan membantu memilih peminatan yang tersedia.',
                'location' => 'Online',
                'days_to_event' => 29,
                'days_to_deadline' => 22,
                'registration_url' => 'https://example.com/register/WebinarPILAR',
            ],

        ];

        foreach ($events as $data) {
            $organization = Organization::where('name', $data['organization'])->firstOrFail();

            Event::firstOrCreate(
                [
                'organization_id' => $organization->id,
                'title' => $data['title'],
                ],

                [
                'category' => $data['category'],
                'description' => $data['description'],
                'location' => $data['location'],
                'event_date' => now()->addDays($data['days_to_event'])->toDateString(),
                'registration_deadline' => now()->addDays($data['days_to_deadline'])->toDateString(),
                'registration_url' => $data['registration_url'],
                'poster_path' => null,
                ]
            );
        }
    }
}
