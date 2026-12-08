<x-layouts.app :title="$vacancy->exists ? 'Edit lowongan' : 'Lowongan baru'">
    <x-page-header eyebrow="Lowongan" :title="$vacancy->exists ? $vacancy->title : 'Lowongan baru'" />
    <form method="POST" action="{{ $vacancy->exists ? route('admin.vacancies.update', $vacancy) : route('admin.vacancies.store') }}" class="grid gap-6 lg:grid-cols-[1fr_300px]">@csrf
        @if ($vacancy->exists) @method('PUT') @endif
        <div class="panel grid gap-5 p-6 sm:grid-cols-2">
            <x-field class="sm:col-span-2" label="Judul posisi" name="title" :value="$vacancy->title" placeholder="mis. Backend Engineer (Laravel)" required />
            <x-field class="sm:col-span-2" label="Ringkasan" name="summary" type="textarea" rows="3" :value="$vacancy->summary" hint="1–2 kalimat yang tampil di bagian atas halaman lowongan." required />
            <x-field class="sm:col-span-2" label="Tanggung jawab" name="responsibilities" type="textarea" rows="6" :value="$vacancy->responsibilities" hint="Satu poin per baris." required />
            <x-field class="sm:col-span-2" label="Kualifikasi" name="requirements" type="textarea" rows="6" :value="$vacancy->requirements" hint="Satu poin per baris." required />
        </div>
        <div class="space-y-5">
            <div class="panel grid gap-4 p-5">
                <x-field label="Status" name="status" type="select" :options="\App\Models\Vacancy::STATUSES" :value="$vacancy->status" />
                <x-field label="Departemen" name="department" type="select" :options="array_combine(\App\Models\Vacancy::DEPARTMENTS, \App\Models\Vacancy::DEPARTMENTS)" :value="$vacancy->department" />
                <x-field label="Lokasi" name="location" :value="$vacancy->location" required />
                <x-field label="Mode kerja" name="work_mode" type="select" :options="\App\Models\Vacancy::MODES" :value="$vacancy->work_mode" />
                <x-field label="Tipe" name="type" type="select" :options="\App\Models\Vacancy::TYPES" :value="$vacancy->type" />
                <div class="grid grid-cols-2 gap-3">
                    <x-field label="Gaji min" name="salary_min" type="number" step="500000" :value="$vacancy->salary_min" />
                    <x-field label="Gaji maks" name="salary_max" type="number" step="500000" :value="$vacancy->salary_max" />
                </div>
                <x-field label="Tanggal tutup" name="closes_at" type="date" :value="$vacancy->closes_at?->format('Y-m-d')" hint="Kosongkan bila sampai terisi." />
            </div>
            <div class="flex gap-2"><button class="btn btn-primary flex-1">Simpan</button><a href="{{ route('admin.vacancies.index') }}" class="btn btn-ghost">Batal</a></div>
        </div>
    </form>
</x-layouts.app>
