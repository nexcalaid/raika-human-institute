<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Enrollment;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@raikainstitute.id'],
            [
                'name' => 'Admin RAIKA',
                'username' => 'adminraika',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'bio' => 'Administrator dan Fasilitator Utama RAIKA Human Institute.',
            ]
        );

        $nadia = User::updateOrCreate(
            ['email' => 'nadia.kusuma@email.com'],
            [
                'name' => 'Nadia Kusuma',
                'username' => 'nadiakusuma',
                'password' => Hash::make('password'),
                'role' => 'member',
                'phone' => '081298765432',
                'bio' => 'Pembelajar kesadaran diri dan praktisi mindfulness.',
            ]
        );

        $bima = User::updateOrCreate(
            ['email' => 'bima.pratama@email.com'],
            [
                'name' => 'Bima Pratama',
                'username' => 'bimapratama',
                'password' => Hash::make('password'),
                'role' => 'member',
                'phone' => '081345678901',
                'bio' => 'Menata ulang ritme hidup dan relasi keluarga.',
            ]
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari.wijaya@email.com'],
            [
                'name' => 'Sari Wijaya',
                'username' => 'sariwijaya',
                'password' => Hash::make('password'),
                'role' => 'member',
                'phone' => '081567890123',
                'bio' => 'Tertarik pada psikologi humanistik dan afirmasi sadar.',
            ]
        );

        // 2. Courses (5 Permanen, 5 Bulanan)
        $coursesData = [
            // 5 Permanen
            [
                'title' => 'Fondasi Kesadaran Diri',
                'slug' => 'fondasi-kesadaran-diri',
                'type' => 'permanen',
                'category' => 'kesadaran',
                'description' => 'Memahami akar pola pikir, emosi, dan respons otomatis manusia untuk membangun kejernihan batin yang stabil.',
                'price' => 450000,
                'instructor_name' => 'Dr. Raika Prameswari',
                'instructor_title' => 'Pendiri & Psikolog Humanistik',
                'instructor_bio' => 'Lebih dari 15 tahun mendampingi individu dalam pemetaan kesadaran dan pemulihan batin.',
                'duration_minutes' => 240,
            ],
            [
                'title' => 'Seni Afirmasi Sadar',
                'slug' => 'seni-afirmasi-sadar',
                'type' => 'permanen',
                'category' => 'afirmasi',
                'description' => 'Merancang kalimat afirmasi yang membumi, selaras dengan realitas batin, dan efektif menggeser narasi negatif.',
                'price' => 380000,
                'instructor_name' => 'Ardian Mahendra, M.Psi.',
                'instructor_title' => 'Fasilitator Afirmasi & Kognitif',
                'instructor_bio' => 'Peneliti dan praktisi restrukturisasi kognitif berbasis kesadaran.',
                'duration_minutes' => 180,
            ],
            [
                'title' => 'Pemetaan Relasi & Batasan Sehat',
                'slug' => 'pemetaan-relasi-batasan-sehat',
                'type' => 'permanen',
                'category' => 'relasi',
                'description' => 'Belajar mengenali dinamika relasi keluarga, pasangan, dan pekerjaan serta membangun batasan yang penuh empati.',
                'price' => 520000,
                'instructor_name' => 'Dr. Raika Prameswari',
                'instructor_title' => 'Pendiri & Psikolog Humanistik',
                'instructor_bio' => 'Lebih dari 15 tahun mendampingi individu dalam pemetaan kesadaran dan pemulihan batin.',
                'duration_minutes' => 270,
            ],
            [
                'title' => 'Arsitektur Ketenangan Batin',
                'slug' => 'arsitektur-ketenangan-batin',
                'type' => 'permanen',
                'category' => 'kesadaran',
                'description' => 'Panduan praktis mengelola kecemasan dan kelelahan mental melalui regulasi sistem saraf dan refleksi terstruktur.',
                'price' => 490000,
                'instructor_name' => 'Larasati Ningrum, M.Psi.',
                'instructor_title' => 'Praktisi Somatik & Mindfulness',
                'instructor_bio' => 'Spesialis regulasi emosi dan pemulihan stres kronis.',
                'duration_minutes' => 210,
            ],
            [
                'title' => 'Dialog Batin & Pengambilan Keputusan',
                'slug' => 'dialog-batin-pengambilan-keputusan',
                'type' => 'permanen',
                'category' => 'afirmasi',
                'description' => 'Mengasah kejelasan intuisi dan logika agar setiap keputusan hidup diambil dari ruang kesadaran, bukan ketakutan.',
                'price' => 420000,
                'instructor_name' => 'Ardian Mahendra, M.Psi.',
                'instructor_title' => 'Fasilitator Afirmasi & Kognitif',
                'instructor_bio' => 'Peneliti dan praktisi restrukturisasi kognitif berbasis kesadaran.',
                'duration_minutes' => 195,
            ],
            // 5 Bulanan
            [
                'title' => 'Klub Refleksi & Afirmasi Harian',
                'slug' => 'klub-refleksi-afirmasi-harian',
                'type' => 'bulanan',
                'category' => 'afirmasi',
                'description' => 'Pendampingan audio afirmasi pagi dan jurnal refleksi malam setiap hari selama 30 hari penuh.',
                'price' => 149000,
                'instructor_name' => 'Dr. Raika Prameswari',
                'instructor_title' => 'Pendiri & Psikolog Humanistik',
                'instructor_bio' => 'Lebih dari 15 tahun mendampingi individu dalam pemetaan kesadaran dan pemulihan batin.',
                'duration_minutes' => 300,
            ],
            [
                'title' => 'Ruang Kesadaran Mingguan',
                'slug' => 'ruang-kesadaran-mingguan',
                'type' => 'bulanan',
                'category' => 'kesadaran',
                'description' => 'Sesi tematik mingguan untuk mengevaluasi pola emosi, melepaskan beban pikiran, dan menata fokus baru.',
                'price' => 175000,
                'instructor_name' => 'Larasati Ningrum, M.Psi.',
                'instructor_title' => 'Praktisi Somatik & Mindfulness',
                'instructor_bio' => 'Spesialis regulasi emosi dan pemulihan stres kronis.',
                'duration_minutes' => 240,
            ],
            [
                'title' => 'Lingkar Relasi Harmonis',
                'slug' => 'lingkar-relasi-harmonis',
                'type' => 'bulanan',
                'category' => 'relasi',
                'description' => 'Latihan komunikasi welas asih dan resolusi konflik bulanan untuk mempererat hubungan bermakna.',
                'price' => 165000,
                'instructor_name' => 'Dr. Raika Prameswari',
                'instructor_title' => 'Pendiri & Psikolog Humanistik',
                'instructor_bio' => 'Lebih dari 15 tahun mendampingi individu dalam pemetaan kesadaran dan pemulihan batin.',
                'duration_minutes' => 220,
            ],
            [
                'title' => 'Meditasi & Napas Pemulihan',
                'slug' => 'meditasi-napas-pemulihan',
                'type' => 'bulanan',
                'category' => 'kesadaran',
                'description' => 'Koleksi audio meditasi terpandu dan teknik pernapasan untuk tidur berkualitas dan kejernihan pikiran.',
                'price' => 129000,
                'instructor_name' => 'Larasati Ningrum, M.Psi.',
                'instructor_title' => 'Praktisi Somatik & Mindfulness',
                'instructor_bio' => 'Spesialis regulasi emosi dan pemulihan stres kronis.',
                'duration_minutes' => 180,
            ],
            [
                'title' => 'Lab Jurnal & Pemetaan Hidup',
                'slug' => 'lab-jurnal-pemetaan-hidup',
                'type' => 'bulanan',
                'category' => 'afirmasi',
                'description' => 'Panduan menulis jurnal reflektif dan lembar kerja evaluasi tujuan hidup setiap bulan.',
                'price' => 159000,
                'instructor_name' => 'Ardian Mahendra, M.Psi.',
                'instructor_title' => 'Fasilitator Afirmasi & Kognitif',
                'instructor_bio' => 'Peneliti dan praktisi restrukturisasi kognitif berbasis kesadaran.',
                'duration_minutes' => 200,
            ],
        ];

        $courses = [];
        foreach ($coursesData as $index => $data) {
            $course = Course::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );
            $courses[] = $course;

            // 5 modules per course (between 4-8)
            $moduleTemplates = [
                ['Pengantar & Peta Kesadaran', 'video', 25],
                ['Mengenali Pola Batin yang Tersembunyi', 'video', 35],
                ['Audio Afirmasi & Penyelarasan Diri', 'audio', 20],
                ['Lembar Kerja Refleksi Terstruktur', 'pdf', 30],
                ['Integrasi dalam Kehidupan Sehari-hari', 'video', 40],
            ];

            foreach ($moduleTemplates as $mIdx => $tpl) {
                CourseModule::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'order_index' => $mIdx + 1,
                    ],
                    [
                        'title' => $tpl[0] . ' — ' . $course->title,
                        'description' => 'Materi mendalam mengenai ' . strtolower($tpl[0]) . ' untuk kelas ' . $course->title . '.',
                        'content_type' => $tpl[1],
                        'media_url' => 'https://example.com/media/' . $course->slug . '-modul-' . ($mIdx + 1),
                        'duration_minutes' => $tpl[2],
                    ]
                );
            }
        }

        // 3. Voucher RAIKA10
        Voucher::updateOrCreate(
            ['code' => 'RAIKA10'],
            [
                'discount_percent' => 10,
                'max_uses' => 100,
                'used_count' => 1,
                'valid_until' => now()->addYear(),
                'is_active' => true,
            ]
        );

        // 4. Transactions & Enrollments for Nadia (1 permanen, 1 bulanan aktif)
        $coursePermanen = $courses[0]; // Fondasi Kesadaran Diri
        $courseBulanan = $courses[5];  // Klub Refleksi & Afirmasi Harian

        $tx1 = Transaction::updateOrCreate(
            ['order_id' => 'RAIKA-MID-20261201-NADIA1'],
            [
                'user_id' => $nadia->id,
                'course_id' => $coursePermanen->id,
                'voucher_code' => 'RAIKA10',
                'gross_amount' => $coursePermanen->price,
                'discount_amount' => (int) ($coursePermanen->price * 0.10),
                'net_amount' => (int) ($coursePermanen->price * 0.90),
                'payment_type' => 'bank_transfer',
                'status' => 'success',
                'paid_at' => now()->subDays(20),
            ]
        );

        Enrollment::updateOrCreate(
            [
                'user_id' => $nadia->id,
                'course_id' => $coursePermanen->id,
            ],
            [
                'transaction_id' => $tx1->id,
                'access_type' => 'permanen',
                'status' => 'active',
                'started_at' => now()->subDays(20),
                'expires_at' => null,
                'progress_percent' => 40,
            ]
        );

        $tx2 = Transaction::updateOrCreate(
            ['order_id' => 'RAIKA-MID-20261210-NADIA2'],
            [
                'user_id' => $nadia->id,
                'course_id' => $courseBulanan->id,
                'voucher_code' => null,
                'gross_amount' => $courseBulanan->price,
                'discount_amount' => 0,
                'net_amount' => $courseBulanan->price,
                'payment_type' => 'gopay',
                'status' => 'success',
                'paid_at' => now()->subDays(24),
            ]
        );

        Enrollment::updateOrCreate(
            [
                'user_id' => $nadia->id,
                'course_id' => $courseBulanan->id,
            ],
            [
                'transaction_id' => $tx2->id,
                'access_type' => 'bulanan',
                'status' => 'active',
                'started_at' => now()->subDays(24),
                'expires_at' => now()->addDays(6),
                'progress_percent' => 60,
            ]
        );

        // Additional transaction for Bima
        $tx3 = Transaction::updateOrCreate(
            ['order_id' => 'RAIKA-MID-20261215-BIMA01'],
            [
                'user_id' => $bima->id,
                'course_id' => $courses[1]->id,
                'voucher_code' => null,
                'gross_amount' => $courses[1]->price,
                'discount_amount' => 0,
                'net_amount' => $courses[1]->price,
                'payment_type' => 'qris',
                'status' => 'success',
                'paid_at' => now()->subDays(10),
            ]
        );

        Enrollment::updateOrCreate(
            [
                'user_id' => $bima->id,
                'course_id' => $courses[1]->id,
            ],
            [
                'transaction_id' => $tx3->id,
                'access_type' => 'permanen',
                'status' => 'active',
                'started_at' => now()->subDays(10),
                'expires_at' => null,
                'progress_percent' => 20,
            ]
        );

        // 5. Articles
        $articlesData = [
            [
                'title' => 'Mengapa Ketenangan Batin Dimulai dari Penerimaan Diri',
                'slug' => 'mengapa-ketenangan-batin-dimulai-dari-penerimaan-diri',
                'category' => 'Refleksi',
                'excerpt' => 'Sering kali kita mencari ketenangan di luar diri, padahal langkah pertama adalah berdamai dengan kondisi batin saat ini.',
                'body' => "Penerimaan diri bukanlah tanda menyerah, melainkan titik awal kesadaran yang jernih. Ketika kita berhenti melawan kenyataan emosional yang sedang hadir, energi batin yang sebelumnya habis untuk menyangkal dapat dialihkan untuk memahami.\n\nDalam pendekatan RAIKA Human Institute, setiap emosi adalah sinyal. Dengan mendengarkannya tanpa menghakimi, kita memetakan ulang langkah kehidupan dengan lebih tenang dan terarah.",
                'is_featured' => true,
            ],
            [
                'title' => 'Merancang Afirmasi Pagi yang Selaras dengan Realitas',
                'slug' => 'merancang-afirmasi-pagi-yang-selaras-dengan-realitas',
                'category' => 'Afirmasi',
                'excerpt' => 'Afirmasi yang efektif bukan sekadar mengulang kalimat positif, melainkan membangun jembatan antara kondisi kini dan arah yang dituju.',
                'body' => "Banyak orang merasa afirmasi tidak bekerja karena kalimat yang diucapkan terasa bertentangan dengan pengalaman batin mereka. Kuncinya adalah menggunakan bahasa yang jujur, membumi, dan bertahap.\n\nMulailah dengan kalimat pengakuan diri, lalu arahkan pada niat yang ingin dibangun hari ini.",
                'is_featured' => false,
            ],
            [
                'title' => 'Pembukaan Batch Baru Kelas Pemetaan Relasi & Batasan Sehat',
                'slug' => 'pembukaan-batch-baru-kelas-pemetaan-relasi',
                'category' => 'Pengumuman',
                'excerpt' => 'Pendaftaran kelas intensif Pemetaan Relasi & Batasan Sehat kini dibuka untuk seluruh member RAIKA.',
                'body' => "Kami mengundang Anda untuk bergabung dalam kelas terbaru yang membahas dinamika relasi sehat di lingkungan keluarga dan profesional.",
                'is_featured' => false,
            ],
        ];

        foreach ($articlesData as $art) {
            Article::updateOrCreate(
                ['slug' => $art['slug']],
                array_merge($art, [
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subDays(5),
                ])
            );
        }

        // 6. Community Posts & Comments
        $post1 = CommunityPost::updateOrCreate(
            ['title' => 'Bagaimana cara menjaga konsistensi refleksi malam di tengah jadwal padat?'],
            [
                'user_id' => $nadia->id,
                'category' => 'Pertanyaan Kelas',
                'body' => 'Saya sudah mengikuti modul Fondasi Kesadaran Diri, namun sering kali kelelahan di malam hari sehingga melewatkan jurnal refleksi. Ada tips praktis dari teman-teman atau fasilitator?',
                'is_answered' => true,
                'likes_count' => 12,
            ]
        );

        CommunityComment::updateOrCreate(
            [
                'post_id' => $post1->id,
                'user_id' => $admin->id,
                'body' => 'Cukup luangkan 3 menit sebelum tidur untuk menuliskan satu hal yang Anda syukuri dan satu emosi yang paling dominan hari ini. Konsistensi kecil lebih berdampak daripada durasi panjang.',
            ]
        );

        $post2 = CommunityPost::updateOrCreate(
            ['title' => 'Pengalaman menerapkan batasan sehat dengan rekan kerja'],
            [
                'user_id' => $bima->id,
                'category' => 'Pengalaman Nyata',
                'body' => 'Minggu ini saya memberanikan diri menyampaikan kapasitas kerja saya secara jujur dan tenang. Ternyata respons tim jauh lebih suportif dari yang saya bayangkan.',
                'is_answered' => false,
                'likes_count' => 8,
            ]
        );

        CommunityComment::updateOrCreate(
            [
                'post_id' => $post2->id,
                'user_id' => $sari->id,
                'body' => 'Inspiratif sekali, Mas Bima! Terima kasih sudah berbagi pengalaman nyatanya.',
            ]
        );

        // 7. Messages & Notifications
        Message::updateOrCreate(
            [
                'sender_id' => $nadia->id,
                'receiver_id' => $admin->id,
                'body' => 'Halo Admin, saya ingin menanyakan apakah modul audio bisa diunduh untuk didengarkan offline?',
            ],
            ['is_read' => true]
        );

        Message::updateOrCreate(
            [
                'sender_id' => $admin->id,
                'receiver_id' => $nadia->id,
                'body' => 'Halo Nadia, terima kasih sudah menghubungi kami. Saat ini modul audio dapat diputar langsung melalui portal pembelajaran member.',
            ],
            ['is_read' => false]
        );

        Notification::updateOrCreate(
            [
                'user_id' => $nadia->id,
                'title' => 'Pembayaran Berhasil',
            ],
            [
                'type' => 'payment',
                'body' => 'Akses kelas Fondasi Kesadaran Diri telah aktif secara permanen.',
                'url' => '/dashboard-member',
                'is_read' => false,
            ]
        );

        Notification::updateOrCreate(
            [
                'user_id' => $nadia->id,
                'title' => 'Pengingat Langganan Bulanan',
            ],
            [
                'type' => 'subscription',
                'body' => 'Langganan Klub Refleksi & Afirmasi Harian Anda akan berakhir dalam 6 hari.',
                'url' => '/dashboard-member',
                'is_read' => false,
            ]
        );
    }
}
