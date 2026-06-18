<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'full_name' => 'Gempur Budi Anarki',
            'title' => 'Software Architect & Cybersecurity Researcher',
            'short_bio' => '“Pendidikan bertujuan untuk mempertajam kecerdasan, memperkukuh kemauan, serta memperhalus perasaan.” — Tan Malaka',
            'bio' => "Saya adalah seorang Software Architect & Cybersecurity Researcher yang berfokus pada pengembangan arsitektur web berskala besar, sistem terdistribusi yang aman, dan riset kerentanan siber. Memiliki latar belakang akademis kuat di Program Studi Ilmu Komputer, Fakultas Sains, Teknologi, dan Ilmu Kesehatan (FSTIK) di Universitas Bina Bangsa Getsempena, saya menggabungkan teori komputasi ilmiah dengan praktik pengembangan rekayasa perangkat lunak modern untuk menciptakan produk digital yang tangguh, andal, dan siap rilis ke pasar.\n\nSebagai penggerak teknologi yang aktif secara organisatoris, saya mendedikasikan kontribusi kepemimpinan sebagai Ketua Promosi Himpunan Mahasiswa Ilmu Komputer (HIMASTER) dan mengemban tanggung jawab sebagai Wakil Ketua Penanggung Jawab di UKM Pemrograman. Partisipasi aktif saya juga meluas ke organisasi strategis lainnya, termasuk Lembaga Dakwah Kampus (LDK), Himpunan Mahasiswa Aceh Selatan (HAMAS), serta dipercaya memimpin divisi publikasi & dokumentasi (PUBDOK) IKMP2T. Melalui peran-peran ini, saya mematangkan kecakapan manajemen proyek tangkas (Agile), kepemimpinan teknologi, serta kolaborasi tim lintas disiplin.",
            'email' => 'gempurbudianarki@gmail.com',
            'location' => 'Banda Aceh, Indonesia',
            'available_status' => 'available',
            'avatar' => 'profil.jpeg',
            'github_url' => 'https://github.com/gempurbudianarki',
            'github_secondary_url' => 'https://github.com/budigempur51-source',
            'linkedin_url' => 'https://www.linkedin.com/in/gempur-budi-anarki-b8977b369/',
            'twitter_url' => 'https://www.instagram.com/gmprbdarki/#',
            'education' => [
                [
                    'school' => 'SDN Krueng Luas',
                    'level' => 'SD',
                    'year' => 'Alumni',
                    'icon' => '📘',
                ],
                [
                    'school' => 'MTsS Ashhabul Yamin',
                    'level' => 'SMP',
                    'year' => 'Alumni',
                    'icon' => '📗',
                ],
                [
                    'school' => 'MAS Ashhabul Yamin',
                    'level' => 'SMA',
                    'year' => 'Alumni',
                    'icon' => '📙',
                ],
                [
                    'school' => 'Universitas Bina Bangsa Getsempena',
                    'level' => 'Fakultas Sains, Teknologi dan Ilmu Kesehatan (FSTIK) prodi ilmu komputer',
                    'year' => 'Mahasiswa',
                    'icon' => '🎓',
                ],
            ],
            'organizations' => [
                [
                    'role' => 'Ketua Promosi',
                    'org' => 'HIMASTER (Himpunan Mahasiswa Ilmu Komputer)',
                    'icon' => '📢',
                    'highlight' => true,
                ],
                [
                    'role' => 'Wakil Ketua Penanggung Jawab',
                    'org' => 'UKM Pemrograman',
                    'icon' => '💻',
                    'highlight' => true,
                ],
                [
                    'role' => 'Anggota',
                    'org' => 'Lembaga Dakwah Kampus (LDK)',
                    'icon' => '🕌',
                    'highlight' => false,
                ],
                [
                    'role' => 'Anggota',
                    'org' => 'HAMAS (Himpunan Mahasiswa Aceh Selatan)',
                    'icon' => '🤝',
                    'highlight' => false,
                ],
                [
                    'role' => 'Ketua PUBDOK',
                    'org' => 'IKMP2T',
                    'icon' => '📋',
                    'highlight' => false,
                ],
            ],
        ]);

        $projects = [
            [
                'title' => 'SiBiling v3 — Sistem Konseling Digital',
                'slug' => 'sibiling-v3',
                'short_description' => 'Platform konseling digital untuk mahasiswa — manajemen sesi, chat real-time, dan tracking progress.',
                'description' => 'SiBiling adalah platform konseling digital berbasis Laravel yang memfasilitasi sesi konseling online di lingkungan kampus. Fitur: manajemen jadwal, chat real-time, pencatatan progress, dan dashboard analitik.',
                'category' => 'Web App',
                'tags' => ['Laravel', 'PHP', 'MySQL', 'Real-time'],
                'repo_url' => 'https://github.com/budigempur51-source/sibiling-v3',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'SiagaBencana — Mitigasi Bencana',
                'slug' => 'siaga-bencana',
                'short_description' => 'Platform mitigasi bencana dengan info real-time, peta evakuasi, dan tips kesiapsiagaan.',
                'description' => 'SiagaBencana dibangun untuk meningkatkan kesiapsiagaan masyarakat Aceh terhadap bencana. Menyediakan informasi real-time, peta interaktif, dan panduan evakuasi.',
                'category' => 'Web App',
                'tags' => ['Laravel', 'Blade', 'API', 'Leaflet'],
                'repo_url' => 'https://github.com/budigempur51-source/SiagaBencana',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Prop Risk — Trading Risk Manager',
                'slug' => 'prop-risk',
                'short_description' => 'Dashboard analisis risiko trading dengan monitoring real-time dan kalkulasi portofolio.',
                'description' => 'Platform manajemen risiko trading profesional dibangun dengan TypeScript. Fitur: dashboard analitik, kalkulasi drawdown, monitoring exposure, dan reporting.',
                'category' => 'Fintech',
                'tags' => ['TypeScript', 'Trading', 'Dashboard', 'Analytics'],
                'repo_url' => 'https://github.com/budigempur51-source/prop-risk-platform',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'E-Voting Himpunan Mahasiswa',
                'slug' => 'web-evoting',
                'short_description' => 'Sistem e-voting aman untuk pemilihan ketua himpunan & BEM dengan enkripsi suara.',
                'description' => 'Platform e-voting digital yang aman, transparan, dan terenkripsi. Dilengkapi autentikasi mahasiswa, verifikasi suara, dan real-time result.',
                'category' => 'Web App',
                'tags' => ['Laravel', 'Blade', 'Security', 'Encryption'],
                'repo_url' => 'https://github.com/gempurbudianarki/web-evoting-himpunan-himaster',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Face Attendance UBBG',
                'slug' => 'face-attendance',
                'short_description' => 'Sistem absensi face recognition terintegrasi database kampus — akurat & real-time.',
                'description' => 'Sistem absensi menggunakan face recognition yang terhubung dengan database mahasiswa UBBG. Mampu mendeteksi dan mencatat kehadiran secara akurat dalam hitungan detik.',
                'category' => 'AI/ML',
                'tags' => ['Python', 'Face Recognition', 'OpenCV', 'Laravel'],
                'repo_url' => 'https://github.com/gempurbudianarki/ubgg-face-attendance',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'AI Trading Bot Beta 1',
                'slug' => 'ai-trading-bot',
                'short_description' => 'Bot trading AI dengan ML pattern recognition untuk analisis dan sinyal pasar.',
                'description' => 'AI Trading Bot menggunakan machine learning untuk menganalisis pola pasar dan memberikan sinyal trading. Dilengkapi backtesting engine dan forward testing mode.',
                'category' => 'AI/ML',
                'tags' => ['Python', 'ML', 'Trading', 'Backtesting'],
                'repo_url' => 'https://github.com/gempurbudianarki/ai-treding-beta-1',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'AI Deteksi Tumor Otak',
                'slug' => 'ai-tumor-detection',
                'short_description' => 'Deep learning model CNN untuk deteksi tumor otak dari citra MRI secara otomatis.',
                'description' => 'Model CNN (Convolutional Neural Network) yang dilatih untuk mendeteksi tumor otak pada hasil scan MRI. Proyek eksplorasi AI/ML di bidang medical imaging.',
                'category' => 'AI/ML',
                'tags' => ['Python', 'CNN', 'Deep Learning', 'Medical'],
                'repo_url' => 'https://github.com/budigempur51-source/AI_PENDETEKSI_TUMOR_OTAK',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Chat Bot Keamanan Siber',
                'slug' => 'chat-bot-saiber',
                'short_description' => 'Chatbot edukasi keamanan siber — tips, ancaman terbaru, dan perlindungan data.',
                'description' => 'Chatbot interaktif yang memberikan edukasi tentang keamanan siber. Mencakup tips perlindungan data, informasi ancaman terbaru, dan panduan keamanan digital.',
                'category' => 'Cybersecurity',
                'tags' => ['Python', 'AI', 'Security', 'Chatbot'],
                'repo_url' => 'https://github.com/budigempur51-source/chat-bot-saiber',
                'is_featured' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        $skills = [
            ['name' => 'PHP', 'category' => 'Languages', 'proficiency' => 85, 'color' => '#787CB5'],
            ['name' => 'JavaScript', 'category' => 'Languages', 'proficiency' => 70, 'color' => '#F0DB4F'],
            ['name' => 'Python', 'category' => 'Languages', 'proficiency' => 65, 'color' => '#3776AB'],
            ['name' => 'HTML/CSS', 'category' => 'Languages', 'proficiency' => 88, 'color' => '#E34F26'],
            ['name' => 'TypeScript', 'category' => 'Languages', 'proficiency' => 50, 'color' => '#3178C6'],
            ['name' => 'Laravel', 'category' => 'Frameworks', 'proficiency' => 82, 'color' => '#FF2D20'],
            ['name' => 'Node.js', 'category' => 'Frameworks', 'proficiency' => 50, 'color' => '#68A063'],
            ['name' => 'Tailwind CSS', 'category' => 'Frameworks', 'proficiency' => 80, 'color' => '#38BDF8'],
            ['name' => 'Bootstrap', 'category' => 'Frameworks', 'proficiency' => 72, 'color' => '#7952B3'],
            ['name' => 'MySQL', 'category' => 'Databases', 'proficiency' => 78, 'color' => '#00758F'],
            ['name' => 'SQLite', 'category' => 'Databases', 'proficiency' => 65, 'color' => '#0F80CC'],
            ['name' => 'Git & GitHub', 'category' => 'Tools & DevOps', 'proficiency' => 80, 'color' => '#F05032'],
            ['name' => 'VS Code', 'category' => 'Tools & DevOps', 'proficiency' => 90, 'color' => '#007ACC'],
            ['name' => 'Postman', 'category' => 'Tools & DevOps', 'proficiency' => 70, 'color' => '#FF6C37'],
            ['name' => 'Linux CLI', 'category' => 'Tools & DevOps', 'proficiency' => 60, 'color' => '#FCC624'],
            ['name' => 'OWASP Top 10', 'category' => 'Cybersecurity', 'proficiency' => 60, 'color' => '#D4AF37'],
            ['name' => 'Burp Suite', 'category' => 'Cybersecurity', 'proficiency' => 50, 'color' => '#FF6633'],
            ['name' => 'Nmap / Recon', 'category' => 'Cybersecurity', 'proficiency' => 55, 'color' => '#2C2C32'],
            ['name' => 'Web Security', 'category' => 'Cybersecurity', 'proficiency' => 65, 'color' => '#66FCF1'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        Contact::create([
            'name' => 'Calon Klien',
            'email' => 'klien@example.com',
            'subject' => 'Tertarik dengan portofoliomu',
            'message' => 'Halo kak, saya tertarik dengan skill full-stack development yang kamu punya. Apakah bisa bantu saya buat website untuk UMKM? Terima kasih!',
            'is_read' => false,
        ]);
    }
}
