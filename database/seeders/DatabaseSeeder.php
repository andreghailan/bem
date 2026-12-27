<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kementerian;
use App\Models\Departemen;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\Aspirasi;
use App\Models\AspirasiTag;
use App\Models\BemSetting;
use App\Models\NilaiUtama;
use App\Models\ProgramKerja;
use App\Models\Anggota;
use App\Models\Layanan;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\InstagramPost;
use App\Models\KalenderKegiatan;
use App\Models\LpjReport;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Roles ─────────────────────────────────────────────────────
        foreach (['super_admin', 'admin', 'kementerian', 'departemen', 'public'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // ── 2. Super Admin ───────────────────────────────────────────────
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@gov.id'],
            ['name' => 'Super Administrator', 'password' => Hash::make('password')]
        );
        $superAdmin->syncRoles(['super_admin']);

        // ── 3. Admin ─────────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@gov.id'],
            ['name' => 'Administrator', 'password' => Hash::make('password')]
        );
        $admin->syncRoles(['admin']);

        // ── 4. Kementerian ───────────────────────────────────────────────
        $kemenKomdigi = Kementerian::firstOrCreate(
            ['slug' => 'komdigi'],
            ['name' => 'Kementerian Komunikasi dan Digital', 'description' => 'Mengelola urusan komunikasi dan transformasi digital nasional.']
        );
        Kementerian::firstOrCreate(
            ['slug' => 'kemenkeu'],
            ['name' => 'Kementerian Keuangan', 'description' => 'Mengelola keuangan dan kekayaan negara.']
        );

        $userKomdigi = User::firstOrCreate(
            ['email' => 'kementerian.komdigi@gov.id'],
            ['name' => 'Pejabat Komdigi', 'password' => Hash::make('password'), 'kementerian_id' => $kemenKomdigi->id]
        );
        $userKomdigi->syncRoles(['kementerian']);

        // ── 5. Departemen ─────────────────────────────────────────────────
        $depHumas = Departemen::firstOrCreate(
            ['slug' => 'humas-komdigi'],
            ['name' => 'Humas', 'kementerian_id' => $kemenKomdigi->id, 'description' => 'Hubungan masyarakat dan komunikasi publik.', 'max_members' => 10]
        );
        $depTeknisi = Departemen::firstOrCreate(
            ['slug' => 'teknisi-komdigi'],
            ['name' => 'Teknisi & Infrastruktur', 'kementerian_id' => $kemenKomdigi->id, 'description' => 'Pengelolaan infrastruktur teknologi informasi.', 'max_members' => 15]
        );
        Departemen::firstOrCreate(
            ['slug' => 'medkre-komdigi'],
            ['name' => 'Multimedia & Kreatif', 'kementerian_id' => $kemenKomdigi->id, 'description' => 'Produksi konten dan desain kreatif digital.', 'max_members' => 8]
        );

        $userHumas = User::firstOrCreate(
            ['email' => 'humas@komdigi.gov.id'],
            ['name' => 'Ketua Humas', 'password' => Hash::make('password'), 'departemen_id' => $depHumas->id, 'kementerian_id' => $kemenKomdigi->id]
        );
        $userHumas->syncRoles(['departemen']);

        $userTeknisi = User::firstOrCreate(
            ['email' => 'teknisi@komdigi.gov.id'],
            ['name' => 'Ketua Teknisi', 'password' => Hash::make('password'), 'departemen_id' => $depTeknisi->id, 'kementerian_id' => $kemenKomdigi->id]
        );
        $userTeknisi->syncRoles(['departemen']);

        // ── 6. Project + Sprints ──────────────────────────────────────────
        $project = Project::firstOrCreate(
            ['name' => 'Transformasi Digital 2025'],
            ['departemen_id' => $depTeknisi->id, 'description' => 'Program percepatan transformasi digital layanan pemerintah.', 'start_date' => '2025-01-01', 'end_date' => '2025-12-31', 'status' => 'active', 'created_by' => $superAdmin->id]
        );
        Sprint::firstOrCreate(
            ['project_id' => $project->id, 'name' => 'Sprint 1 - Discovery'],
            ['goal' => 'Identifikasi kebutuhan dan studi kelayakan', 'start_date' => '2025-01-01', 'end_date' => '2025-01-31', 'status' => 'completed']
        );
        Sprint::firstOrCreate(
            ['project_id' => $project->id, 'name' => 'Sprint 2 - Development'],
            ['goal' => 'Pembangunan fitur utama platform', 'start_date' => '2025-02-01', 'end_date' => '2025-03-31', 'status' => 'active']
        );

        // ── 7. Public User + Aspirasi Samples ────────────────────────────
        $publicUser = User::firstOrCreate(
            ['email' => 'warga@publik.id'],
            ['name' => 'Warga Aktif', 'password' => Hash::make('password')]
        );
        $publicUser->syncRoles(['public']);

        $samples = [
            ['title' => 'Perbaikan Jalan Rusak di Jalan Sudirman', 'body' => 'Jalan di depan kantor saya sudah rusak parah selama 3 bulan. Banyak pengendara motor yang jatuh karena lubang yang cukup besar. Mohon segera diperbarui.', 'status' => 'in_progress', 'tags' => ['infrastruktur', 'jalan']],
            ['title' => 'Permohonan Penambahan Lampu Penerangan Jalan', 'body' => 'Kawasan perumahan kami sangat gelap di malam hari sejak awal tahun. Ini sangat membahayakan keamanan warga.', 'status' => 'pending', 'tags' => ['penerangan', 'keamanan']],
            ['title' => 'Aspirasi Peningkatan Layanan Kesehatan Puskesmas', 'body' => 'Antrian di puskesmas sangat panjang. Mohon penambahan tenaga medis dan digitalisasi sistem antrian.', 'status' => 'resolved', 'tags' => ['kesehatan', 'pelayanan-publik']],
        ];

        foreach ($samples as $s) {
            $tags = $s['tags'];
            unset($s['tags']);
            $asp = Aspirasi::firstOrCreate(
                ['title' => $s['title']],
                array_merge($s, ['user_id' => $publicUser->id, 'is_anonymous' => false, 'views_count' => rand(10, 200)])
            );
            foreach ($tags as $t) {
                AspirasiTag::firstOrCreate(['aspirasi_id' => $asp->id, 'tag_name' => $t]);
            }
        }

        // ── 8. BEM Public Website Samples ────────────────────────────────
        BemSetting::firstOrCreate(
            ['nama_bem' => 'BEM Kabinet NawaSena'],
            [
                'universitas' => 'STT NURUL FIKRI',
                'fakultas' => 'Lintas Fakultas',
                'periode' => '2026/2027',
                'visi' => 'Mewujudkan BEM yang responsif, dekat dengan mahasiswa, dan menjadi ruang aspirasi yang mendorong terciptanya lingkungan kampus yang progresif, aktif, dan produktif melalui soliditas internal, regenerasi berkelanjutan, serta gerakan yang nyata manfaatnya bagi mahasiswa dan masyarakat.',
                'misi' => "1. Memperkuat internal BEM melalui alur kerja yang jelas, kaderisasi yang berkelanjutan, dan pembagian peran yang efektif.\n2. Membangun kolaborasi yang solid antar elemen kampus agar setiap program benar-benar menjawab kebutuhan mahasiswa.\n3. Menghadirkan BEM yang dekat dan inklusif dengan membuka ruang aspirasi, advokasi, dan keterlibatan aktif mahasiswa di setiap kegiatan.\n4. Mewujudkan BEM yang adaptif dan berkelanjutan dengan tata kelola yang transparan serta keterlibatan dalam gerakan mahasiswa baik di dalam kampus maupun kegiatan sosial yang bermanfaat bagi masyarakat.",
                'nama_presma' => 'Raka Pratama',
                'nim_presma' => '2310101010',
                'nama_wapresma' => 'Nadia Putri',
                'nim_wapresma' => '2310101020',
                'link_youtube_profile' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'instagram_username' => 'bemnawasena',
                'warna_primer' => '#0f766e',
                'warna_sekunder' => '#f59e0b',
            ]
        );

        foreach ([
            ['judul' => 'Integritas', 'deskripsi' => 'Bertindak jujur, terbuka, dan akuntabel dalam setiap kebijakan.', 'icon' => '🛡️', 'urutan' => 1],
            ['judul' => 'Kolaborasi', 'deskripsi' => 'Membangun sinergi lintas himpunan, UKM, dan civitas akademika.', 'icon' => '🤝', 'urutan' => 2],
            ['judul' => 'Inovasi', 'deskripsi' => 'Mendorong solusi kreatif untuk menjawab persoalan mahasiswa.', 'icon' => '💡', 'urutan' => 3],
        ] as $item) {
            NilaiUtama::firstOrCreate(['judul' => $item['judul']], $item);
        }

        foreach ([
            ['judul' => 'BEM Open House', 'slug' => 'bem-open-house', 'deskripsi_singkat' => 'Pengenalan kabinet, departemen, dan kanal kolaborasi mahasiswa baru.', 'konten' => '<p>Kegiatan open house untuk memperkenalkan seluruh departemen dan agenda prioritas BEM.</p>', 'departemen' => 'Kaderisasi', 'status' => 'aktif', 'urutan' => 1],
            ['judul' => 'Gerakan Kampus Hijau', 'slug' => 'gerakan-kampus-hijau', 'deskripsi_singkat' => 'Program pengurangan sampah plastik dan edukasi lingkungan kampus.', 'konten' => '<p>Program berkelanjutan untuk meningkatkan kepedulian lingkungan di area kampus.</p>', 'departemen' => 'Lingkungan', 'status' => 'aktif', 'urutan' => 2],
            ['judul' => 'Career Preparation Week', 'slug' => 'career-preparation-week', 'deskripsi_singkat' => 'Pelatihan CV, simulasi interview, dan mentoring karier mahasiswa.', 'konten' => '<p>Kolaborasi dengan alumni dan mitra industri untuk meningkatkan kesiapan karier.</p>', 'departemen' => 'Pengembangan SDM', 'status' => 'rencana', 'urutan' => 3],
        ] as $item) {
            ProgramKerja::firstOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ([
            ['nama' => 'Raka Pratama', 'nim' => '2310101010', 'jabatan' => 'Presiden Mahasiswa', 'departemen' => 'Pimpinan', 'urutan' => 1, 'is_active' => true],
            ['nama' => 'Nadia Putri', 'nim' => '2310101020', 'jabatan' => 'Wakil Presiden Mahasiswa', 'departemen' => 'Pimpinan', 'urutan' => 2, 'is_active' => true],
            ['nama' => 'Farhan Akbar', 'nim' => '2310101030', 'jabatan' => 'Koordinator Departemen Advokasi', 'departemen' => 'Advokasi', 'urutan' => 3, 'is_active' => true],
            ['nama' => 'Salsa Aulia', 'nim' => '2310101040', 'jabatan' => 'Koordinator Departemen Media', 'departemen' => 'Media', 'urutan' => 4, 'is_active' => true],
            ['nama' => 'Dina Maharani', 'nim' => '2310101050', 'jabatan' => 'Koordinator Departemen PSDM', 'departemen' => 'Pengembangan SDM', 'urutan' => 5, 'is_active' => true],
        ] as $item) {
            Anggota::firstOrCreate(['nim' => $item['nim']], $item);
        }

        foreach ([
            ['nama_layanan' => 'Pengajuan Surat Rekomendasi', 'deskripsi' => 'Layanan pengajuan surat rekomendasi kegiatan mahasiswa.', 'icon' => '📄', 'link_form' => 'https://example.com/form-surat', 'urutan' => 1, 'is_active' => true],
            ['nama_layanan' => 'Layanan Advokasi', 'deskripsi' => 'Adukan kendala akademik maupun non-akademik secara aman.', 'icon' => '🧭', 'link_form' => 'https://forms.gle/g3UdbqDeGgHEaw2k9', 'urutan' => 2, 'is_active' => true],
            ['nama_layanan' => 'Kolaborasi Event', 'deskripsi' => 'Ajukan kolaborasi dengan departemen BEM untuk event kampus.', 'icon' => '🎪', 'link_form' => 'https://example.com/form-kolaborasi', 'urutan' => 3, 'is_active' => true],
        ] as $item) {
            Layanan::firstOrCreate(['nama_layanan' => $item['nama_layanan']], $item);
        }

        foreach ([
            ['judul' => 'BEM Luncurkan Program 100 Hari Kerja', 'slug' => 'bem-luncurkan-program-100-hari', 'ringkasan' => 'Rangkaian program awal untuk memperkuat pelayanan mahasiswa dan literasi digital.', 'konten' => '<p>Program 100 hari kerja difokuskan pada pelayanan aspirasi, pelatihan mahasiswa, dan penguatan media informasi kampus.</p>', 'penulis' => 'Humas BEM', 'kategori' => 'berita', 'is_published' => true, 'published_at' => now()->subDays(7)],
            ['judul' => 'Tips Manajemen Waktu Mahasiswa Aktif Organisasi', 'slug' => 'tips-manajemen-waktu-mahasiswa', 'ringkasan' => 'Strategi sederhana agar akademik dan organisasi bisa berjalan seimbang.', 'konten' => '<p>Gunakan prioritas mingguan, time-blocking, dan evaluasi rutin untuk menjaga performa akademik sekaligus kontribusi organisasi.</p>', 'penulis' => 'Departemen PSDM', 'kategori' => 'artikel', 'is_published' => true, 'published_at' => now()->subDays(4)],
            ['judul' => 'Pengumuman Open Recruitment Panitia Dies Natalis', 'slug' => 'pengumuman-oprec-panitia-dies-natalis', 'ringkasan' => 'Kesempatan terbuka untuk seluruh mahasiswa bergabung sebagai panitia.', 'konten' => '<p>Pendaftaran dibuka hingga akhir bulan. Silakan isi formulir dan ikuti tahapan seleksi sesuai ketentuan.</p>', 'penulis' => 'Sekretariat BEM', 'kategori' => 'pengumuman', 'is_published' => true, 'published_at' => now()->subDays(1)],
        ] as $item) {
            Artikel::firstOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ([
            ['judul_kegiatan' => 'Rapat Koordinasi Kabinet', 'foto' => 'bem/galeri/sample-1.jpg', 'keterangan' => 'Koordinasi bulanan antardepartemen.', 'tanggal_kegiatan' => now()->subDays(20)->toDateString(), 'urutan' => 1],
            ['judul_kegiatan' => 'Seminar Kepemimpinan Mahasiswa', 'foto' => 'bem/galeri/sample-2.jpg', 'keterangan' => 'Pelatihan leadership dan komunikasi publik.', 'tanggal_kegiatan' => now()->subDays(12)->toDateString(), 'urutan' => 2],
            ['judul_kegiatan' => 'Aksi Sosial Kampus', 'foto' => 'bem/galeri/sample-3.jpg', 'keterangan' => 'Kegiatan sosial kolaboratif bersama UKM.', 'tanggal_kegiatan' => now()->subDays(5)->toDateString(), 'urutan' => 3],
        ] as $item) {
            Galeri::firstOrCreate(['judul_kegiatan' => $item['judul_kegiatan']], $item);
        }

        foreach ([
            ['link_post' => 'https://www.instagram.com/p/C0Sample01/', 'thumbnail_url' => 'https://placehold.co/600x600/png', 'caption' => 'Suasana rapat koordinasi kabinet pekan ini.', 'author_name' => 'BEM Kabinet NawaSena', 'urutan' => 1],
            ['link_post' => 'https://www.instagram.com/p/C0Sample02/', 'thumbnail_url' => 'https://placehold.co/600x600/png', 'caption' => 'Program kerja departemen advokasi telah dimulai.', 'author_name' => 'BEM Kabinet NawaSena', 'urutan' => 2],
            ['link_post' => 'https://www.instagram.com/p/C0Sample03/', 'thumbnail_url' => 'https://placehold.co/600x600/png', 'caption' => 'Dokumentasi kegiatan sosial bersama mahasiswa.', 'author_name' => 'BEM Kabinet NawaSena', 'urutan' => 3],
        ] as $item) {
            InstagramPost::firstOrCreate(
                ['link_post' => $item['link_post']],
                array_merge($item, ['last_fetched_at' => now()])
            );
        }

        foreach ([
            ['judul_event' => 'Kickoff Program Kerja', 'deskripsi' => 'Peluncuran resmi agenda prioritas semester genap.', 'tanggal_mulai' => now()->startOfMonth()->addDays(3)->toDateString(), 'warna' => '#0f766e', 'tipe' => 'proker', 'is_published' => true],
            ['judul_event' => 'Hari Libur Nasional', 'deskripsi' => 'Libur nasional kalender akademik.', 'tanggal_mulai' => now()->startOfMonth()->addDays(10)->toDateString(), 'warna' => '#dc2626', 'tipe' => 'hari_libur', 'is_published' => true],
            ['judul_event' => 'Townhall Aspirasi Mahasiswa', 'deskripsi' => 'Forum dialog terbuka antara BEM dan mahasiswa.', 'tanggal_mulai' => now()->startOfMonth()->addDays(17)->toDateString(), 'warna' => '#1d4ed8', 'tipe' => 'pengumuman', 'is_published' => true],
        ] as $item) {
            KalenderKegiatan::firstOrCreate(
                ['judul_event' => $item['judul_event'], 'tanggal_mulai' => $item['tanggal_mulai']],
                $item
            );
        }

        // ── 9. LPJ Samples ────────────────────────────────────────────────
        $lpjFiles = [
            'lpj/lpj-humas-jan-2026.pdf' => "LPJ Humas Januari 2026\nRingkasan kegiatan dan evaluasi.",
            'lpj/lpj-teknisi-feb-2026.pdf' => "LPJ Teknisi Februari 2026\nProgress infrastruktur dan kendala.",
            'lpj/lpj-komdigi-mar-2026.pdf' => "LPJ Kementerian Komdigi Maret 2026\nRekap koordinasi lintas departemen.",
            'lpj/lpj-admin-audit-q1-2026.pdf' => "LPJ Admin Audit Q1 2026\nMonitoring dan audit administrasi.",
        ];

        foreach ($lpjFiles as $file => $content) {
            if (!Storage::disk('public')->exists($file)) {
                Storage::disk('public')->put($file, $content);
            }
        }

        foreach ([
            [
                'judul' => 'LPJ Humas Januari 2026',
                'keterangan' => 'Laporan kegiatan publikasi, dokumentasi, dan media sosial.',
                'file_path' => 'lpj/lpj-humas-jan-2026.pdf',
                'uploaded_by' => $userHumas->id,
                'uploader_role' => 'departemen',
                'kementerian_id' => $kemenKomdigi->id,
                'departemen_id' => $depHumas->id,
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDays(8),
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(8),
            ],
            [
                'judul' => 'LPJ Teknisi Februari 2026',
                'keterangan' => 'Laporan maintenance server, jaringan, dan sistem monitoring.',
                'file_path' => 'lpj/lpj-teknisi-feb-2026.pdf',
                'uploaded_by' => $userTeknisi->id,
                'uploader_role' => 'departemen',
                'kementerian_id' => $kemenKomdigi->id,
                'departemen_id' => $depTeknisi->id,
                'status' => 'review',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => now()->subDays(2),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(2),
            ],
            [
                'judul' => 'LPJ Kementerian Komdigi Maret 2026',
                'keterangan' => 'Rekap pelaksanaan program strategis tingkat kementerian.',
                'file_path' => 'lpj/lpj-komdigi-mar-2026.pdf',
                'uploaded_by' => $userKomdigi->id,
                'uploader_role' => 'kementerian',
                'kementerian_id' => $kemenKomdigi->id,
                'departemen_id' => null,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'judul' => 'LPJ Admin Audit Q1 2026',
                'keterangan' => 'Laporan audit administratif triwulan pertama.',
                'file_path' => 'lpj/lpj-admin-audit-q1-2026.pdf',
                'uploaded_by' => $admin->id,
                'uploader_role' => 'admin',
                'kementerian_id' => null,
                'departemen_id' => null,
                'status' => 'rejected',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => now()->subHours(20),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subHours(20),
            ],
        ] as $lpj) {
            LpjReport::updateOrCreate(
                ['judul' => $lpj['judul']],
                $lpj
            );
        }

        $this->command->info('✅ Seeder done! Credentials:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['super_admin', 'superadmin@gov.id', 'password'],
                ['admin', 'admin@gov.id', 'password'],
                ['kementerian', 'kementerian.komdigi@gov.id', 'password'],
                ['departemen', 'humas@komdigi.gov.id', 'password'],
                ['public', 'warga@publik.id', 'password'],
            ]
        );
    }
}
