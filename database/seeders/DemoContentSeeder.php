<?php

namespace Database\Seeders;

use App\Enums\AchievementCategory;
use App\Enums\AchievementLevel;
use App\Enums\PostStatus;
use App\Enums\TeacherType;
use App\Models\Achievement;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Message;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Konten contoh agar tampilan situs langsung terlihat hidup.
 * Hapus/ubah dari panel admin kapan saja.
 */
class DemoContentSeeder extends Seeder
{
    protected int $imageSeed = 1;

    public function run(): void
    {
        if (Post::query()->exists()) {
            $this->command?->info('Konten demo dilewati (data sudah ada).');

            return;
        }

        $this->teachers();
        $this->posts();
        $this->announcements();
        $this->events();
        $this->albums();
        $this->achievements();
        $this->extracurriculars();
        $this->facilities();
        $this->downloads();
        $this->testimonials();
        $this->messages();
    }

    protected function image(string $dir, int $w = 1200, int $h = 800): ?string
    {
        $seed = $this->imageSeed++;

        return DemoImage::make("demo/{$dir}/{$seed}.jpg", $seed, $w, $h);
    }

    protected function teachers(): void
    {
        $rows = [
            ['Dr. Siti Rahmawati, M.Pd.', TeacherType::Leader, 'Kepala Sekolah', null, 'S3 Manajemen Pendidikan'],
            ['Drs. Bambang Sutrisno', TeacherType::Leader, 'Wakasek Kurikulum', 'Matematika', 'S1 Pendidikan Matematika'],
            ['Hj. Nur Aini, S.Pd.', TeacherType::Leader, 'Wakasek Kesiswaan', 'PPKn', 'S1 PPKn'],
            ['Agus Prasetyo, S.T., M.Pd.', TeacherType::Leader, 'Wakasek Sarpras', 'Informatika', 'S2 Teknologi Pendidikan'],
            ['Dewi Lestari, S.Pd.', TeacherType::Teacher, 'Wali Kelas X-1', 'Bahasa Indonesia', 'S1 Pendidikan Bahasa Indonesia'],
            ['Rudi Hartono, S.Si.', TeacherType::Teacher, 'Pembina Olimpiade', 'Fisika', 'S1 Fisika'],
            ['Maya Sari, S.Pd.', TeacherType::Teacher, 'Wali Kelas XI-2', 'Bahasa Inggris', 'S1 Pendidikan Bahasa Inggris'],
            ['Ahmad Fauzi, S.Pd.I.', TeacherType::Teacher, null, 'Pendidikan Agama Islam', 'S1 Pendidikan Agama Islam'],
            ['Rina Wulandari, S.Pd.', TeacherType::Teacher, 'Wali Kelas XII-1', 'Kimia', 'S1 Pendidikan Kimia'],
            ['Yusuf Hidayat, S.Or.', TeacherType::Teacher, 'Pembina Futsal', 'PJOK', 'S1 Pendidikan Olahraga'],
            ['Fitri Handayani, S.Pd.', TeacherType::Teacher, null, 'Biologi', 'S1 Pendidikan Biologi'],
            ['Hendra Gunawan, S.E.', TeacherType::Teacher, null, 'Ekonomi', 'S1 Ekonomi'],
            ['Larasati Putri, S.Sn.', TeacherType::Teacher, 'Pembina Paduan Suara', 'Seni Budaya', 'S1 Seni Musik'],
            ['Eko Saputra, S.Pd.', TeacherType::Teacher, null, 'Sejarah', 'S1 Pendidikan Sejarah'],
            ['Sri Wahyuni', TeacherType::Staff, 'Kepala Tata Usaha', null, 'D3 Administrasi'],
            ['Andi Setiawan, A.Md.', TeacherType::Staff, 'Pustakawan', null, 'D3 Perpustakaan'],
            ['Wawan Kurniawan', TeacherType::Staff, 'Operator Dapodik', null, 'S1 Sistem Informasi'],
        ];

        foreach ($rows as $i => [$name, $type, $position, $subject, $education]) {
            Teacher::query()->create(compact('name', 'type', 'position', 'subject', 'education') + [
                'nip' => $type === TeacherType::Staff ? null : '19'.str_pad((string) (750101 + $i * 731), 6, '0').' 200'.($i % 9).' 1 00'.($i % 9),
                'sort_order' => $i,
            ]);
        }
    }

    protected function posts(): void
    {
        $author = User::query()->first();
        $cat = Category::query()->pluck('id', 'name');

        $posts = [
            ['Siswa Raih Medali Emas Olimpiade Sains Tingkat Provinsi', 'Prestasi', true, 'Tim olimpiade sekolah berhasil membawa pulang medali emas bidang Fisika dan perak bidang Kimia.'],
            ['Peringatan Hari Guru Nasional Berlangsung Meriah', 'Kegiatan', false, 'Siswa menampilkan pentas seni dan memberikan apresiasi kepada para guru.'],
            ['Implementasi Projek P5: Siswa Olah Sampah Jadi Produk Bernilai', 'Akademik', false, 'Melalui tema gaya hidup berkelanjutan, siswa memproduksi ecobrick dan kompos.'],
            ['Kunjungan Edukatif ke Museum dan Pusat Sains', 'Kegiatan', false, 'Kegiatan pembelajaran di luar kelas untuk memperkaya wawasan sejarah dan sains siswa.'],
            ['Tim Futsal Sekolah Juara 1 Turnamen Antar-SMA', 'Prestasi', false, 'Kemenangan dramatis melalui adu penalti di babak final.'],
            ['Workshop Literasi Digital untuk Orang Tua Siswa', 'Kegiatan', false, 'Sekolah mengajak orang tua memahami keamanan berinternet bagi anak.'],
            ['Pentingnya Membaca 15 Menit Sebelum Pelajaran', 'Opini', false, 'Gerakan literasi sekolah terbukti meningkatkan minat baca siswa.'],
            ['Persiapan Asesmen Nasional Berbasis Komputer', 'Akademik', false, 'Simulasi ANBK dilaksanakan untuk memastikan kesiapan perangkat dan siswa.'],
            ['Pelantikan Pengurus OSIS Periode Baru', 'Kegiatan', false, 'Pengurus baru diharapkan membawa program-program inovatif.'],
        ];

        foreach ($posts as $i => [$title, $category, $featured, $excerpt]) {
            Post::query()->create([
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $this->articleBody($title, $excerpt),
                'category_id' => $cat[$category] ?? null,
                'user_id' => $author?->id,
                'image' => $this->image('posts'),
                'status' => PostStatus::Published,
                'is_featured' => $featured,
                'published_at' => now()->subDays($i * 4 + 1)->setTime(8 + $i % 6, 0),
                'views' => random_int(40, 900),
            ]);
        }
    }

    protected function articleBody(string $title, string $excerpt): string
    {
        return <<<HTML
            <p>{$excerpt} Kegiatan ini menjadi bagian dari komitmen sekolah untuk menghadirkan pengalaman belajar yang bermakna bagi seluruh warga sekolah.</p>
            <p>Kepala sekolah menyampaikan apresiasi kepada seluruh pihak yang telah terlibat. “Kami bangga dengan semangat dan kerja keras anak-anak. Semoga capaian ini menjadi motivasi untuk terus berkembang,” ujarnya.</p>
            <h2>Rangkaian Kegiatan</h2>
            <ul>
                <li>Pembukaan dan sambutan oleh kepala sekolah</li>
                <li>Kegiatan inti bersama siswa dan guru pendamping</li>
                <li>Refleksi dan penyerahan apresiasi</li>
            </ul>
            <p>Ke depan, sekolah akan terus mendorong kegiatan serupa sebagai sarana pengembangan potensi siswa, baik di bidang akademik maupun non-akademik.</p>
            <blockquote>Pendidikan bukan sekadar mengisi wadah, melainkan menyalakan api.</blockquote>
            <p>Ikuti terus informasi terbaru seputar kegiatan sekolah melalui situs ini dan akun media sosial resmi kami.</p>
            HTML;
    }

    protected function announcements(): void
    {
        $items = [
            ['Jadwal Penilaian Akhir Semester Ganjil', true],
            ['Libur Semester dan Pembagian Rapor', true],
            ['Pengumpulan Berkas Beasiswa Prestasi', false],
            ['Pemberitahuan Rapat Komite dan Orang Tua Siswa', false],
            ['Perubahan Jam Masuk Selama Bulan Ramadan', false],
        ];

        foreach ($items as $i => [$title, $pinned]) {
            Announcement::query()->create([
                'title' => $title,
                'body' => '<p>Diberitahukan kepada seluruh siswa dan orang tua/wali bahwa '.mb_strtolower($title).' akan dilaksanakan sesuai jadwal terlampir.</p><p>Mohon untuk memperhatikan informasi ini dengan saksama. Untuk pertanyaan lebih lanjut, silakan menghubungi wali kelas masing-masing atau bagian tata usaha.</p><p>Atas perhatian dan kerja samanya kami ucapkan terima kasih.</p>',
                'is_pinned' => $pinned,
                'published_at' => now()->subDays($i * 3)->setTime(9, 0),
            ]);
        }
    }

    protected function events(): void
    {
        $items = [
            ['Penilaian Akhir Semester', 6, 5, 'Ruang Kelas'],
            ['Rapat Pleno Orang Tua Siswa', 10, 0, 'Aula Sekolah'],
            ['Pentas Seni dan Gelar Karya P5', 18, 1, 'Lapangan Utama'],
            ['Pembagian Rapor Semester Ganjil', 24, 0, 'Ruang Kelas'],
            ['Class Meeting dan Lomba Antar-Kelas', 13, 2, 'Lapangan & Aula'],
            ['Upacara Hari Pahlawan', -32, 0, 'Lapangan Utama'],
            ['Seminar Motivasi Kelas XII', -20, 0, 'Aula Sekolah'],
            ['Donor Darah Bersama PMI', -45, 0, 'Ruang UKS'],
        ];

        foreach ($items as [$title, $offset, $duration, $location]) {
            $start = now()->addDays($offset)->setTime(7, 30);

            Event::query()->create([
                'title' => $title,
                'description' => '<p>Kegiatan '.mb_strtolower($title).' diikuti oleh seluruh siswa dan guru. Peserta diharapkan hadir tepat waktu dan mengenakan seragam sesuai ketentuan.</p>',
                'location' => $location,
                'start_at' => $start,
                'end_at' => $duration > 0 ? $start->copy()->addDays($duration)->setTime(12, 0) : $start->copy()->setTime(12, 0),
                'image' => $offset > 0 && $offset < 15 ? $this->image('events', 1000, 1000) : null,
            ]);
        }
    }

    protected function albums(): void
    {
        foreach ([
            ['Upacara Hari Kemerdekaan', 7],
            ['Kegiatan Pramuka Perkemahan', 8],
            ['Lomba Sains Antar-Kelas', 6],
            ['Wisuda dan Pelepasan Kelas XII', 9],
            ['Bakti Sosial Ramadan', 6],
        ] as $i => [$title, $count]) {
            $photos = [];
            for ($p = 0; $p < $count; $p++) {
                $photos[] = $this->image('gallery', 1200, [800, 1000, 700, 900][$p % 4]);
            }

            Album::query()->create([
                'title' => $title,
                'description' => 'Dokumentasi kegiatan '.mb_strtolower($title).' yang diikuti dengan penuh semangat oleh siswa dan guru.',
                'photos' => $photos,
                'date' => now()->subWeeks($i * 3 + 1),
            ]);
        }
    }

    protected function achievements(): void
    {
        foreach ([
            ['Olimpiade Sains Nasional Bidang Fisika', 'Medali Emas', 'Rizky Pratama (XI-1)', AchievementLevel::Province, AchievementCategory::Academic],
            ['Lomba Debat Bahasa Inggris', 'Juara 1', 'Tim Debat Sekolah', AchievementLevel::Regency, AchievementCategory::Academic],
            ['Turnamen Futsal Pelajar', 'Juara 1', 'Tim Futsal Putra', AchievementLevel::Regency, AchievementCategory::NonAcademic],
            ['Festival Paduan Suara Pelajar', 'Juara 2', 'Paduan Suara Sekolah', AchievementLevel::National, AchievementCategory::NonAcademic],
            ['Kompetisi Karya Tulis Ilmiah Remaja', 'Juara 3', 'Nabila Azzahra (XII-2)', AchievementLevel::National, AchievementCategory::Academic],
            ['Lomba Pencak Silat Pelajar', 'Medali Perak', 'Dimas Saputra (X-3)', AchievementLevel::Province, AchievementCategory::NonAcademic],
            ['Olimpiade Matematika', 'Juara Harapan 1', 'Salsabila Putri (X-1)', AchievementLevel::Regency, AchievementCategory::Academic],
        ] as $i => [$title, $rank, $participant, $level, $category]) {
            Achievement::query()->create([
                'title' => $title,
                'rank' => $rank,
                'participant' => $participant,
                'level' => $level,
                'category' => $category,
                'organizer' => $level === AchievementLevel::National ? 'Kementerian Pendidikan' : 'Dinas Pendidikan',
                'date' => now()->subWeeks($i * 2 + 1),
                'image' => $this->image('achievements', 1000, 750),
                'description' => 'Selamat atas prestasi yang membanggakan. Semoga menjadi inspirasi bagi seluruh siswa.',
            ]);
        }
    }

    protected function extracurriculars(): void
    {
        foreach ([
            ['Pramuka', 'Kak Yusuf Hidayat', 'Jumat, 14.00 – 16.00'],
            ['Paskibra', 'Hj. Nur Aini, S.Pd.', 'Sabtu, 08.00 – 11.00'],
            ['Futsal', 'Yusuf Hidayat, S.Or.', 'Selasa & Kamis, 15.00 – 17.00'],
            ['Paduan Suara', 'Larasati Putri, S.Sn.', 'Rabu, 14.30 – 16.30'],
            ['Klub Robotik & Coding', 'Agus Prasetyo, S.T., M.Pd.', 'Kamis, 14.30 – 16.30'],
            ['English Club', 'Maya Sari, S.Pd.', 'Senin, 14.30 – 16.00'],
            ['Palang Merah Remaja', 'Fitri Handayani, S.Pd.', 'Jumat, 14.00 – 15.30'],
            ['Pencak Silat', 'Eko Saputra, S.Pd.', 'Sabtu, 07.30 – 10.00'],
        ] as $i => [$name, $coach, $schedule]) {
            Extracurricular::query()->create([
                'name' => $name,
                'coach' => $coach,
                'schedule' => $schedule,
                'description' => "Ekstrakurikuler {$name} menjadi wadah bagi siswa untuk mengembangkan minat, bakat, kerja sama tim, dan jiwa kepemimpinan.\n\nKegiatan dilaksanakan secara rutin dengan bimbingan pembina berpengalaman, serta aktif mengikuti berbagai kompetisi di tingkat kabupaten hingga nasional.",
                'image' => $this->image('extracurriculars', 900, 1100),
                'sort_order' => $i,
            ]);
        }
    }

    protected function facilities(): void
    {
        foreach ([
            ['Laboratorium Komputer', '40 unit komputer dengan koneksi internet fiber untuk pembelajaran informatika dan ANBK.'],
            ['Perpustakaan Digital', 'Koleksi lebih dari 10.000 buku dan akses e-book untuk mendukung gerakan literasi.'],
            ['Laboratorium Sains', 'Laboratorium Fisika, Kimia, dan Biologi dengan peralatan praktikum lengkap.'],
            ['Lapangan Olahraga', 'Lapangan serbaguna untuk futsal, basket, voli, dan upacara.'],
            ['Masjid Sekolah', 'Tempat ibadah yang nyaman sekaligus pusat kegiatan keagamaan siswa.'],
            ['Ruang Kelas Multimedia', 'Setiap kelas dilengkapi proyektor, pendingin udara, dan akses Wi-Fi.'],
        ] as $i => [$name, $description]) {
            Facility::query()->create([
                'name' => $name,
                'description' => $description,
                'image' => $this->image('facilities', 1200, 900),
                'sort_order' => $i,
            ]);
        }
    }

    protected function downloads(): void
    {
        foreach ([
            ['Kalender Akademik Tahun Ajaran Berjalan', 'Kalender'],
            ['Formulir Pendaftaran Murid Baru', 'Formulir'],
            ['Formulir Izin Tidak Masuk Sekolah', 'Formulir'],
            ['Panduan Kurikulum Merdeka', 'Kurikulum'],
        ] as [$title, $category]) {
            $name = str($title)->slug().'.pdf';
            $path = 'downloads/demo/'.$name;
            Storage::disk('public')->put($path, $this->simplePdf($title));

            Download::query()->create([
                'title' => $title,
                'category' => $category,
                'description' => 'Dokumen contoh. Ganti dengan file asli melalui panel admin.',
                'file' => $path,
                'file_name' => $name,
                'download_count' => random_int(5, 200),
            ]);
        }
    }

    /** PDF satu halaman yang valid, cukup untuk contoh unduhan. */
    protected function simplePdf(string $text): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 20 Tf 72 760 Td ({$text}) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $i => $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$obj}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach ($offsets as $o) {
            $pdf .= str_pad((string) $o, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }

        return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    protected function testimonials(): void
    {
        foreach ([
            ['Aulia Rahman', 'Alumni 2021 — Mahasiswa Teknik', 'Guru-gurunya sangat peduli dan selalu mendorong kami berani mencoba. Bekal dari sekolah ini sangat membantu saya di bangku kuliah.'],
            ['Ibu Ratna Dewi', 'Orang tua siswa kelas XI', 'Komunikasi sekolah dengan orang tua sangat baik. Anak saya berkembang pesat, tidak hanya nilai tetapi juga kepercayaan dirinya.'],
            ['Bima Sakti', 'Alumni 2019 — Atlet Silat', 'Ekstrakurikuler di sini benar-benar dibina dengan serius. Dari sinilah saya pertama kali bertanding hingga tingkat nasional.'],
        ] as $i => [$name, $role, $quote]) {
            Testimonial::query()->create(compact('name', 'role', 'quote') + ['sort_order' => $i]);
        }
    }

    protected function messages(): void
    {
        Message::query()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081298765432',
            'subject' => 'Informasi pendaftaran murid baru',
            'message' => "Selamat siang, saya ingin menanyakan jadwal dan persyaratan pendaftaran murid baru untuk tahun ajaran depan.\n\nTerima kasih.",
        ]);
        Message::query()->create([
            'name' => 'Lina Marlina',
            'email' => 'lina@example.com',
            'subject' => 'Permohonan kunjungan sekolah',
            'message' => 'Kami dari komunitas literasi ingin mengajukan kunjungan dan kolaborasi kegiatan membaca bersama siswa.',
            'read_at' => now(),
        ]);
    }
}
