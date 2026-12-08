<x-layouts.app title="Kirim lamaran">
    <x-page-header eyebrow="Lamar · {{ $vacancy->department }}" :title="$vacancy->title" subtitle="Lengkapi data di bawah. Nama dan email diambil dari akunmu." />
    <form method="POST" action="{{ route('applications.store', $vacancy) }}" class="grid gap-8 lg:grid-cols-[1fr_280px]">@csrf
        <div class="panel grid gap-5 p-6 sm:grid-cols-2">
            <div class="sm:col-span-2 flex items-center gap-3 rounded-xl bg-paper px-4 py-3">
                <x-avatar :name="auth()->user()->name" />
                <div class="text-sm"><p class="font-semibold">{{ auth()->user()->name }}</p><p class="text-muted">{{ auth()->user()->email }}</p></div>
            </div>
            <x-field label="Nomor telepon" name="phone" placeholder="0812 3456 7890" required />
            <x-field label="Pengalaman (tahun)" name="experience_years" type="number" min="0" max="40" :value="0" required />
            <x-field label="Portofolio / LinkedIn" name="portfolio_url" type="url" placeholder="https://" hint="Opsional." />
            <x-field label="Gaji yang diharapkan (Rp/bulan)" name="expected_salary" type="number" step="500000" placeholder="12000000" hint="Opsional, angka saja." />
            <x-field class="sm:col-span-2" label="Surat pengantar" name="cover_letter" type="textarea" rows="8" placeholder="Ceritakan kenapa kamu cocok untuk posisi ini dan satu pekerjaan yang paling kamu banggakan." required />
        </div>
        <aside class="space-y-4 text-sm">
            <div class="panel p-5">
                <p class="eyebrow mb-3">Setelah kamu kirim</p>
                <ol class="space-y-3 text-muted">
                    <li><span class="font-semibold text-ink">1.</span> Lamaran masuk ke pipeline tim HR.</li>
                    <li><span class="font-semibold text-ink">2.</span> Status berubah di halaman “Lamaran saya”.</li>
                    <li><span class="font-semibold text-ink">3.</span> Jadwal interview muncul di dashboard.</li>
                </ol>
            </div>
            <button class="btn btn-primary w-full rounded-full py-3">Kirim lamaran</button>
            <a href="{{ route('jobs.show', $vacancy) }}" class="btn w-full text-muted hover:text-ink">Batal</a>
        </aside>
    </form>
</x-layouts.app>
