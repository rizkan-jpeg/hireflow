<?php

return [
    'name' => env('APP_NAME', 'HireFlow'),
    'tagline' => 'Portal karier & pelacakan kandidat',
    'logo' => 'Hf',
    'fonts' => 'https://fonts.bunny.net/css?family=figtree:400,500,600,700|newsreader:400,500,600,400i&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1543269664-56d93c1b41a6?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Satu tempat untuk melamar, satu tempat untuk tahu kabarnya.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Lowongan', 'admin.vacancies.index', 'briefcase', 'admin.vacancies.*'],
        ['Pipeline kandidat', 'admin.pipeline', 'list', 'admin.pipeline|admin.applications.*'],
        ['Pengguna', 'admin.users.index', 'users', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Lamaran saya', 'applications.index', 'list', 'applications.*'],
        ['Cari lowongan', 'jobs.index', 'search', 'jobs.*'],
    ],

    'demo_notice' => 'Proyek portofolio — perusahaan, lowongan, dan kandidat adalah data contoh.',
];
