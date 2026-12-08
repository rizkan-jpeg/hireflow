<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;

/** Fictional vacancies and candidates for the portfolio demo. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(19);

        $jobs = [
            ['Backend Engineer (Laravel)', 'Engineering', 'Jakarta', 'full_time', 'hybrid', 14_000_000, 22_000_000, 'open', 21,
                'Membangun dan merawat API untuk aplikasi pemesanan yang dipakai ribuan pengguna setiap hari.',
                "Merancang endpoint REST dan menulis test otomatis\nMengoptimalkan query database yang lambat\nReview kode rekan satu tim\nIkut rotasi on-call ringan, maksimal satu minggu per bulan",
                "2+ tahun pengalaman dengan PHP dan Laravel\nPaham SQL dan indexing\nTerbiasa dengan Git dan code review\nNilai plus: pengalaman dengan queue dan caching"],
            ['Product Designer', 'Design', 'Bandung', 'full_time', 'remote', 12_000_000, 18_000_000, 'open', 14,
                'Merancang alur produk dari riset sampai prototipe, bekerja dekat dengan engineer dan PM.',
                "Melakukan wawancara pengguna dan merangkum temuan\nMembuat wireframe, prototipe, dan desain final\nMerawat design system bersama tim\nMenguji desain dengan pengguna nyata",
                "Portofolio yang menunjukkan proses, bukan hanya hasil akhir\nMahir Figma\nBisa menjelaskan keputusan desain dengan data\nBahasa Indonesia dan Inggris yang baik"],
            ['Frontend Engineer', 'Engineering', 'Jakarta', 'full_time', 'hybrid', 13_000_000, 20_000_000, 'open', 30,
                'Mengubah desain menjadi antarmuka yang cepat, rapi, dan mudah diakses.',
                "Membangun komponen UI yang bisa dipakai ulang\nMenjaga performa dan aksesibilitas halaman\nBekerja dengan designer untuk detail interaksi",
                "Menguasai HTML, CSS, dan JavaScript modern\nPengalaman dengan Tailwind CSS atau framework sejenis\nPeduli pada detail visual"],
            ['Digital Marketing Specialist', 'Marketing', 'Surabaya', 'full_time', 'onsite', 8_000_000, 12_000_000, 'open', 10,
                'Menjalankan kampanye berbayar dan organik untuk menambah pengguna baru.',
                "Mengelola iklan di media sosial dan mesin pencari\nMembuat laporan performa mingguan\nBerkoordinasi dengan tim konten",
                "1+ tahun mengelola anggaran iklan\nTerbiasa membaca data analitik\nKreatif dan rapi dalam dokumentasi"],
            ['Product Manager', 'Product', 'Jakarta', 'full_time', 'hybrid', 20_000_000, 30_000_000, 'open', 28,
                'Memimpin satu area produk: menentukan prioritas, menulis spesifikasi, dan mengukur hasil.',
                "Menyusun roadmap per kuartal bersama stakeholder\nMenulis spesifikasi yang jelas untuk tim engineering\nMenetapkan dan memantau metrik keberhasilan",
                "3+ tahun sebagai PM atau peran serupa\nNyaman bekerja dengan data\nKomunikasi tertulis yang kuat"],
            ['People Operations Associate', 'Operations', 'Jakarta', 'full_time', 'onsite', 7_000_000, 10_000_000, 'open', 18,
                'Menjaga proses onboarding, administrasi karyawan, dan kegiatan tim berjalan lancar.',
                "Mengelola onboarding dan offboarding\nMenjawab pertanyaan karyawan seputar kebijakan\nMenyiapkan acara internal",
                "Teliti dan terorganisir\nPengalaman administrasi HR menjadi nilai plus\nRamah dan responsif"],
            ['Finance Intern', 'Finance', 'Jakarta', 'internship', 'onsite', 3_500_000, null, 'open', 12,
                'Magang 6 bulan membantu tim keuangan dalam rekonsiliasi dan laporan bulanan.',
                "Membantu rekonsiliasi transaksi harian\nMenyiapkan data untuk laporan bulanan\nMerapikan arsip dokumen keuangan",
                "Mahasiswa tingkat akhir Akuntansi atau Keuangan\nMenguasai spreadsheet\nBisa magang penuh waktu 6 bulan"],
            ['Data Analyst', 'Product', 'Yogyakarta', 'contract', 'remote', 10_000_000, 15_000_000, 'draft', null,
                'Kontrak 12 bulan untuk membangun dashboard dan analisis perilaku pengguna.',
                "Menulis query SQL untuk kebutuhan analisis\nMembangun dashboard untuk tim produk",
                "Mahir SQL\nPengalaman dengan alat BI"],
            ['Content Writer', 'Marketing', 'Bandung', 'contract', 'remote', 6_000_000, 8_000_000, 'closed', -5,
                'Menulis artikel blog dan materi kampanye.',
                "Menulis 8–10 artikel per bulan\nMenyunting tulisan tim",
                "Portofolio tulisan\nPaham dasar SEO"],
        ];

        $vacancies = collect($jobs)->map(fn ($j, $i) => Vacancy::create([
            'title' => $j[0], 'department' => $j[1], 'location' => $j[2], 'type' => $j[3], 'work_mode' => $j[4],
            'salary_min' => $j[5], 'salary_max' => $j[6], 'status' => $j[7], 'closes_at' => $j[8] === null ? null : today()->addDays($j[8]),
            'summary' => $j[9], 'responsibilities' => $j[10], 'requirements' => $j[11],
            'created_at' => now()->subDays(30 - $i * 2), 'updated_at' => now()->subDays(30 - $i * 2),
        ]));

        $names = ['Nadia Putri', 'Rizky Pratama', 'Ayu Lestari', 'Bima Santoso', 'Citra Maharani', 'Dimas Saputra', 'Eka Wulandari', 'Fajar Nugroho',
            'Gita Permata', 'Hendra Wijaya', 'Intan Sari', 'Joko Susilo', 'Kartika Dewi', 'Lukman Hakim', 'Maya Anggraini', 'Nanda Kurniawan',
            'Oktavia Ramadhani', 'Putu Adi', 'Rahma Fitri', 'Sigit Purnomo'];
        $candidates = collect($names)->map(fn ($n) => User::create([
            'name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user',
        ]));

        $letters = [
            'Saya tertarik karena produk ini dipakai banyak orang setiap hari. Di pekerjaan terakhir saya memimpin perbaikan alur checkout yang menurunkan keluhan pelanggan secara nyata.',
            'Tiga tahun terakhir saya bekerja di tim kecil sehingga terbiasa memegang banyak peran. Saya ingin fokus dan berkembang lebih dalam di bidang ini bersama tim yang lebih besar.',
            'Saya baru menyelesaikan beberapa proyek pribadi yang relevan dan ingin membawanya ke lingkungan kerja nyata. Saya cepat belajar dan senang menerima masukan.',
            'Yang membuat saya melamar adalah cara tim ini menulis tentang proses kerjanya. Saya percaya dokumentasi yang baik sama pentingnya dengan hasil akhir.',
        ];

        // [vacancy index => stages of its applicants]
        $plan = [
            0 => ['applied', 'applied', 'screening', 'screening', 'interview', 'interview', 'offer', 'rejected', 'rejected'],
            1 => ['applied', 'screening', 'interview', 'interview', 'offer', 'hired', 'rejected'],
            2 => ['applied', 'applied', 'screening', 'interview', 'rejected'],
            3 => ['applied', 'screening', 'screening', 'interview', 'hired'],
            4 => ['applied', 'screening', 'rejected'],
            5 => ['applied', 'interview', 'offer'],
            6 => ['applied', 'applied', 'screening'],
            8 => ['hired', 'rejected', 'rejected'],
        ];

        $order = array_keys(Application::STAGES);
        foreach ($plan as $vi => $stages) {
            $pool = $candidates->shuffle()->values();
            foreach ($stages as $k => $stage) {
                $this->application($vacancies[$vi], $pool[$k], $stage, $letters[($vi + $k) % 4], $order);
            }
        }

        // Demo candidate: one live interview, one in screening, one closed out.
        $demo = User::firstWhere('email', 'user@demo.test');
        $this->application($vacancies[1], $demo, 'interview', $letters[0], $order, now()->addDays(2)->setTime(10, 0));
        $this->application($vacancies[2], $demo, 'screening', $letters[1], $order);
        $this->application($vacancies[8], $demo, 'rejected', $letters[3], $order);
    }

    private function application(Vacancy $v, User $u, string $stage, string $letter, array $order, $interviewAt = null): void
    {
        $applied = now()->subDays(mt_rand(3, 20))->setTime(mt_rand(8, 20), mt_rand(0, 59));
        $reached = $stage === 'rejected' ? mt_rand(0, 2) : array_search($stage, $order);
        $interviewAt ??= $reached >= 2 ? now()->addDays(mt_rand(-4, 6))->setTime(mt_rand(9, 16), 0) : null;
        if ($stage === 'interview' && $interviewAt->isPast()) {
            $interviewAt = now()->addDays(mt_rand(1, 6))->setTime(mt_rand(9, 16), 0);
        }

        $a = Application::create([
            'vacancy_id' => $v->id, 'user_id' => $u->id, 'stage' => $stage,
            'phone' => '08'.mt_rand(11, 59).' '.mt_rand(1000, 9999).' '.mt_rand(1000, 9999),
            'portfolio_url' => mt_rand(0, 1) ? 'https://portfolio.contoh.test/'.str()->slug($u->name) : null,
            'experience_years' => mt_rand(0, 8), 'expected_salary' => $v->salary_min ? (int) round($v->salary_min * (mt_rand(95, 130) / 100), -5) : null,
            'cover_letter' => $letter, 'rating' => $stage === 'applied' ? null : mt_rand(2, 5),
            'interview_at' => $interviewAt, 'created_at' => $applied, 'updated_at' => $applied,
        ]);

        $t = $applied->copy();
        $a->events()->create(['stage' => 'applied', 'note' => 'Lamaran dikirim.', 'created_at' => $t]);
        for ($i = 1; $i <= $reached; $i++) {
            $t = $t->copy()->addHours(mt_rand(20, 70));
            $s = $order[$i];
            $note = $s === 'interview' && $a->interview_at
                ? 'Diundang interview pada '.$a->interview_at->translatedFormat('l, j M Y · H:i').'.'
                : 'Status berubah ke '.Application::STAGES[$s].'.';
            $a->events()->create(['stage' => $s, 'note' => $note, 'created_at' => min($t, now())]);
            if ($i === 1) {
                $a->events()->create(['note' => 'CV sesuai kebutuhan, lanjut ke tahap berikutnya.', 'internal' => true, 'created_at' => min($t->copy()->addMinutes(5), now())]);
            }
        }
        if ($stage === 'rejected') {
            $a->events()->create(['stage' => 'rejected', 'note' => 'Status berubah ke Tidak lanjut.', 'created_at' => min($t->copy()->addHours(30), now())]);
        }
    }
}
