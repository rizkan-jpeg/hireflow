<x-layouts.public description="HireFlow: portal karier dan applicant tracking. Lamar, pantau tahap seleksi, dan kelola pipeline kandidat. Proyek portofolio dengan data contoh.">
<main>
    <section class="mx-auto grid max-w-[1160px] gap-12 px-6 pt-14 pb-20 lg:grid-cols-[1.1fr_1fr] lg:items-center lg:pt-20">
        <div class="fade-up">
            <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted"><span class="size-1.5 rounded-full bg-ok"></span>{{ $stats['open'] }} posisi sedang dibuka</p>
            <h1 class="font-display text-[48px] leading-[1.02] tracking-[-0.02em] sm:text-[72px]">Lamar sekali.<br><em class="text-brand">Tahu kabarnya</em> di setiap tahap.</h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-muted">HireFlow menggabungkan halaman karier dan pipeline rekrutmen. Kandidat melihat posisi lamarannya, tim HR memindahkan kandidat dari screening sampai penawaran.</p>
            <div class="mt-9 flex flex-wrap items-center gap-3">
                <a href="{{ route('jobs.index') }}" class="btn btn-primary rounded-full px-6 py-3">Lihat lowongan <x-icon name="arrow" /></a>
                <a href="{{ route('login') }}" class="btn rounded-full px-5 py-3 text-ink hover:bg-ink/5">Masuk ke demo</a>
            </div>
        </div>
        <div class="relative fade-up" style="animation-delay:.1s">
            <img src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?auto=format&fit=crop&w=1000&h=1100&q=78" alt="Dua perempuan berbincang dalam sesi interview di ruang kantor yang terang" class="aspect-[10/11] w-full rounded-[28px] object-cover">
            {{-- Candidate status card, drawn in HTML --}}
            <div class="absolute -bottom-8 left-4 w-[300px] rounded-2xl border border-line bg-surface p-5 shadow-[0_24px_60px_-20px_rgba(21,48,42,.35)] sm:-left-12">
                <div class="flex items-center gap-3">
                    <x-avatar name="Nadia Putri" />
                    <div class="min-w-0"><p class="text-sm font-semibold">Product Designer</p><p class="text-xs text-muted">Lamaran · 12 hari lalu</p></div>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-1.5">
                    @foreach ([1, 1, 2, 0, 0] as $s)<span @class(['h-1.5 rounded-full', 'bg-brand' => $s === 1, 'bg-apricot' => $s === 2, 'bg-ink/10' => $s === 0])></span>@endforeach
                </div>
                <p class="mt-3 text-xs text-ink/80"><span class="font-semibold">Interview</span> · Kamis, 10.00 WIB</p>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-surface">
        <div class="mx-auto grid max-w-[1160px] grid-cols-3 divide-x divide-line px-6 py-8 text-center">
            @foreach ([[$stats['open'], 'posisi dibuka'], [$stats['departments'], 'departemen'], [$stats['hired'], 'kandidat diterima']] as [$n, $l])
                <div><p class="font-display text-4xl">{{ $n }}</p><p class="mt-1 text-xs uppercase tracking-[0.14em] text-muted">{{ $l }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-[1160px] px-6 py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="font-display text-4xl tracking-tight sm:text-5xl">Posisi terbaru</h2>
            <a href="{{ route('jobs.index') }}" class="text-sm font-semibold text-brand hover:underline">Semua lowongan →</a>
        </div>
        <div class="mt-6 border-t border-ink">
            @foreach ($latest as $v)<x-job-row :vacancy="$v" />@endforeach
        </div>
    </section>

    <section id="cara-kerja" class="bg-side text-side-ink">
        <div class="mx-auto grid max-w-[1160px] gap-14 px-6 py-20 lg:grid-cols-[1fr_1.1fr] lg:items-center">
            <img src="https://images.unsplash.com/photo-1758691737207-e75821e080cb?auto=format&fit=crop&w=900&h=760&q=75" alt="Perekrut dan kandidat berbincang di kantor modern" class="aspect-[9/7.6] w-full rounded-[24px] object-cover">
            <div>
                <h2 class="font-display text-4xl leading-tight tracking-tight sm:text-5xl">Dua sisi, satu <em class="text-apricot">alur</em>.</h2>
                <dl class="mt-10 space-y-8">
                    @foreach ([['Kandidat', 'Daftar, kirim lamaran dengan surat pengantar, lalu lihat lamaran bergerak: masuk, screening, interview, penawaran.'], ['Tim HR', 'Buka atau tutup lowongan, lihat semua kandidat per tahap, beri nilai 1–5, jadwalkan interview, dan tulis catatan internal.'], ['Riwayat', 'Setiap perpindahan tahap tercatat. Kandidat melihat kabar resmi, catatan internal hanya terlihat oleh HR.']] as [$t, $d])
                        <div class="grid gap-2 border-t border-white/15 pt-5 sm:grid-cols-[140px_1fr]"><dt class="font-semibold text-apricot">{{ $t }}</dt><dd class="leading-relaxed text-side-ink/75">{{ $d }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1160px] px-6 py-20 text-center">
        <h2 class="mx-auto max-w-2xl font-display text-4xl leading-tight tracking-tight">Coba dari dua sisi.</h2>
        <p class="mt-3 text-muted">Kandidat <code class="rounded bg-ink/5 px-1.5 py-0.5 text-sm">user@demo.test</code> · HR <code class="rounded bg-ink/5 px-1.5 py-0.5 text-sm">admin@demo.test</code> · kata sandi <code class="rounded bg-ink/5 px-1.5 py-0.5 text-sm">password</code></p>
        <a href="{{ route('login') }}" class="btn btn-primary mt-8 rounded-full px-6 py-3">Masuk ke demo <x-icon name="arrow" /></a>
    </section>
</main>
</x-layouts.public>
