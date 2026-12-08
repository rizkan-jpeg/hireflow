# HireFlow

**Portal karier + applicant tracking** — kandidat mencari lowongan, melamar, dan memantau tahap seleksinya; tim HR mengelola lowongan dan memindahkan kandidat lewat pipeline dari screening sampai diterima.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Perusahaan, lowongan, dan kandidat adalah **data contoh fiktif**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Publik** | Halaman karier dan daftar lowongan dengan pencarian, filter departemen dan mode kerja; detail lowongan (gaji, lokasi, tanggal tutup). Draf tidak tampil, lowongan ditutup tidak menerima lamaran |
| **User** (kandidat) | Kirim lamaran (telepon, pengalaman, portofolio, ekspektasi gaji, surat pengantar) — satu lamaran per posisi |
| | "Lamaran saya": tahap saat ini, progres 5 langkah, riwayat, jadwal interview; tarik lamaran selama masih di tahap awal |
| **Admin** (HR) | CRUD lowongan (draf / dibuka / ditutup, slug otomatis, validasi rentang gaji) |
| | Pipeline kandidat per tahap (Masuk → Screening → Interview → Penawaran → Diterima / Tidak lanjut), filter per lowongan |
| | Detail kandidat: ubah tahap, nilai 1–5, jadwal interview (wajib saat pindah ke Interview), catatan internal yang tidak terlihat kandidat |
| | Dashboard: lowongan dibuka, pelamar 7 hari, funnel kandidat, interview terjadwal, pelamar belum ditinjau |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, kandidat hanya bisa membuka lamarannya sendiri, catatan internal disaring di server, validasi semua input.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/hireflow.git && cd hireflow
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (HR) | `admin@demo.test` | `password` |
| User (kandidat) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes: login, role, halaman publik, lamar + validasi, privasi lamaran, tarik lamaran, pipeline, CRUD lowongan
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus HireFlow: `app/Models/{Vacancy,Application,ApplicationEvent}.php`, `app/Http/Controllers/{JobBoardController,ApplicationController,Admin/*}.php`, `routes/project.php`, `resources/views/{jobs,applications,admin,dashboard}`, `resources/css/theme.css`.

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Christina @ wocintechchat.com, Vitaly Gariev, Brooke Cagle. Font: Newsreader & Figtree (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
