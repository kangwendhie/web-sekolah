<?php

namespace Database\Seeders;

use App\Enums\PageMenu;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data minimum agar situs siap dipakai: akun admin, pengaturan awal,
 * halaman profil standar, dan kategori berita.
 */
class EssentialSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@sekolah.test');
        $password = env('ADMIN_PASSWORD', 'password');

        User::query()->firstOrCreate(['email' => $email], [
            'name' => 'Administrator',
            'password' => $password,
            'role' => UserRole::Admin,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->command?->warn(env('ADMIN_PASSWORD')
            ? "Akun admin: {$email} (sandi dari ADMIN_PASSWORD di .env)."
            : "Akun admin: {$email} / {$password} — segera ganti kata sandi setelah login!");

        $defaults = [
            'school_name' => 'SMA Tunas Bangsa',
            'school_tagline' => 'Unggul dalam Prestasi, Santun dalam Pekerti',
            'school_level' => 'SMA',
            'school_npsn' => '12345678',
            'school_accreditation' => 'A (Unggul)',
            'founded_year' => '1985',
            'footer_about' => 'Sekolah menengah atas yang berkomitmen mencetak generasi cerdas, berkarakter, dan berdaya saing global melalui pembelajaran yang inovatif dan menyenangkan.',
            'address' => 'Jl. Pendidikan No. 1, Kelurahan Contoh, Kecamatan Contoh, Kota Contoh 12345',
            'phone' => '(021) 1234 5678',
            'whatsapp' => '081234567890',
            'email' => 'info@sekolah.test',
            'office_hours' => 'Senin – Jumat, 07.00 – 15.00 WIB',
            'hero_title' => 'Membangun Generasi Cerdas & Berkarakter',
            'hero_subtitle' => 'Lingkungan belajar yang modern, inklusif, dan inspiratif untuk menyiapkan siswa menghadapi masa depan.',
            'about_short' => 'Kami adalah sekolah yang mengedepankan keseimbangan antara prestasi akademik, pembentukan karakter, dan pengembangan bakat setiap siswa.',
            'vision' => 'Terwujudnya peserta didik yang beriman, berprestasi, berkarakter Pancasila, dan berwawasan global.',
            'mission' => implode("\n", [
                'Menyelenggarakan pembelajaran aktif, kreatif, dan berbasis teknologi.',
                'Menanamkan nilai keimanan, kejujuran, dan kedisiplinan.',
                'Mengembangkan potensi akademik dan non-akademik siswa secara optimal.',
                'Membangun budaya sekolah yang bersih, hijau, dan ramah anak.',
                'Menjalin kemitraan dengan orang tua, masyarakat, dan dunia usaha.',
            ]),
            'principal_name' => 'Dr. Siti Rahmawati, M.Pd.',
            'principal_title' => 'Kepala Sekolah',
            'principal_greeting' => "Assalamu'alaikum warahmatullahi wabarakatuh. Salam sejahtera bagi kita semua.\n\nPuji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa atas rahmat-Nya sehingga situs resmi sekolah ini dapat hadir sebagai sarana informasi dan komunikasi antara sekolah, siswa, orang tua, dan masyarakat.\n\nKami berkomitmen menghadirkan pendidikan yang tidak hanya berfokus pada capaian akademik, tetapi juga pembentukan karakter, kreativitas, dan kepedulian sosial. Melalui kurikulum yang adaptif, guru-guru yang profesional, serta fasilitas yang terus kami tingkatkan, kami berharap setiap siswa dapat tumbuh menjadi pribadi yang unggul dan siap menghadapi tantangan zaman.\n\nTerima kasih atas kepercayaan dan dukungan seluruh pihak. Mari bersama-sama kita wujudkan generasi emas Indonesia.",
            'stat_students' => '864',
            'stat_classes' => '24',
            'spmb_active' => '1',
            'spmb_title' => 'Penerimaan Murid Baru',
            'spmb_year' => (now()->year + 1).'/'.(now()->year + 2),
            'spmb_description' => 'Pendaftaran peserta didik baru telah dibuka. Daftarkan putra-putri Anda dan jadilah bagian dari keluarga besar kami.',
            'spmb_url' => '/halaman/spmb',
            'theme_color' => 'blue',
            'meta_description' => 'Situs resmi sekolah: profil, berita, pengumuman, agenda, prestasi, dan informasi penerimaan murid baru.',
        ];

        // Jangan menimpa pengaturan yang sudah diubah admin.
        Setting::setMany(array_diff_key($defaults, Setting::query()->pluck('value', 'key')->all()));

        foreach ([
            ['Sejarah Sekolah', PageMenu::Profile, 1, '<p>Sekolah kami didirikan pada tahun 1985 atas prakarsa tokoh masyarakat setempat yang peduli terhadap pendidikan. Berawal dari enam ruang kelas sederhana, sekolah terus berkembang hingga kini memiliki fasilitas lengkap dan ratusan siswa berprestasi.</p><h2>Perjalanan</h2><ul><li><strong>1985</strong> — Sekolah resmi berdiri dengan 120 siswa angkatan pertama.</li><li><strong>2002</strong> — Pembangunan gedung laboratorium dan perpustakaan.</li><li><strong>2015</strong> — Meraih akreditasi A.</li><li><strong>2024</strong> — Menerapkan Kurikulum Merdeka secara penuh.</li></ul><p>Silakan ubah konten ini melalui panel admin pada menu <em>Konten › Halaman</em>.</p>'],
            ['Visi & Misi', PageMenu::Profile, 2, '<h2>Visi</h2><p>Terwujudnya peserta didik yang beriman, berprestasi, berkarakter Pancasila, dan berwawasan global.</p><h2>Misi</h2><ol><li>Menyelenggarakan pembelajaran aktif, kreatif, dan berbasis teknologi.</li><li>Menanamkan nilai keimanan, kejujuran, dan kedisiplinan.</li><li>Mengembangkan potensi akademik dan non-akademik siswa secara optimal.</li><li>Membangun budaya sekolah yang bersih, hijau, dan ramah anak.</li><li>Menjalin kemitraan dengan orang tua, masyarakat, dan dunia usaha.</li></ol>'],
            ['Struktur Organisasi', PageMenu::Profile, 3, '<p>Struktur organisasi sekolah terdiri atas Kepala Sekolah, Komite Sekolah, Wakil Kepala Sekolah bidang Kurikulum, Kesiswaan, Sarana Prasarana, dan Hubungan Masyarakat, serta Kepala Tata Usaha.</p><p>Unggah bagan struktur organisasi sebagai gambar melalui editor halaman ini.</p>'],
            ['Kurikulum', PageMenu::Academic, 1, '<p>Sekolah menerapkan <strong>Kurikulum Merdeka</strong> yang memberikan keleluasaan bagi siswa untuk memilih mata pelajaran sesuai minat dan bakat, dilengkapi Projek Penguatan Profil Pelajar Pancasila (P5).</p><h2>Program Unggulan</h2><ul><li>Kelas literasi digital dan coding</li><li>Bimbingan olimpiade sains</li><li>Program tahfiz dan pembinaan karakter</li><li>Kelas bahasa asing (Inggris, Jepang)</li></ul>'],
            ['Kalender Akademik', PageMenu::Academic, 2, '<p>Kalender akademik tahun ajaran berjalan dapat diunduh di menu <a href="/unduhan">Unduhan</a>.</p>'],
            ['Tata Tertib Siswa', PageMenu::Student, 1, '<p>Tata tertib disusun untuk menciptakan lingkungan belajar yang aman, nyaman, dan disiplin.</p><ol><li>Siswa hadir di sekolah paling lambat pukul 06.45.</li><li>Berpakaian seragam sesuai ketentuan hari.</li><li>Menjaga kebersihan dan ketertiban lingkungan sekolah.</li><li>Bersikap sopan santun kepada guru, karyawan, dan sesama siswa.</li></ol>'],
            ['OSIS', PageMenu::Student, 2, '<p>Organisasi Siswa Intra Sekolah (OSIS) menjadi wadah siswa untuk belajar berorganisasi, memimpin, dan menyelenggarakan berbagai kegiatan positif.</p>'],
            ['SPMB', PageMenu::Admission, 1, '<h2>Jadwal Pendaftaran</h2><ul><li><strong>Pendaftaran online:</strong> Mei – Juni</li><li><strong>Verifikasi berkas:</strong> Juni</li><li><strong>Pengumuman hasil:</strong> awal Juli</li></ul><h2>Persyaratan</h2><ol><li>Fotokopi ijazah / surat keterangan lulus</li><li>Fotokopi akta kelahiran dan kartu keluarga</li><li>Pas foto berwarna 3×4 (2 lembar)</li><li>Sertifikat prestasi (jika ada)</li></ol><p>Informasi lebih lanjut hubungi panitia melalui halaman <a href="/kontak">Kontak</a>.</p>'],
        ] as [$title, $menu, $order, $body]) {
            Page::query()->firstOrCreate(['title' => $title], [
                'body' => $body,
                'menu' => $menu,
                'sort_order' => $order,
                'is_published' => true,
            ]);
        }

        foreach (['Kegiatan', 'Prestasi', 'Akademik', 'Pengumuman Kelulusan', 'Opini'] as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }
    }
}
