<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Rekrutmen" title="Ringkasan rekrutmen" :subtitle="now()->translatedFormat('l, j F Y')">
        <x-slot:actions><a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary"><x-icon name="plus" /> Lowongan baru</a></x-slot:actions>
    </x-page-header>

    <div class="mb-8 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line lg:grid-cols-4">
        <x-stat class="bg-surface p-5" label="Lowongan dibuka" :value="$stats['open']" />
        <x-stat class="bg-surface p-5" label="Pelamar 7 hari" :value="$stats['week']" />
        <x-stat class="bg-surface p-5" label="Tahap interview" :value="$stats['interview']" />
        <x-stat class="bg-surface p-5" label="Diterima" :value="$stats['hired']" :hint="$total ? round($stats['hired'] / $total * 100).'% dari semua pelamar' : null" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.25fr_1fr]">
        <section class="panel p-6">
            <div class="flex items-baseline justify-between"><p class="font-semibold">Funnel kandidat</p><p class="text-xs text-muted">{{ $total }} lamaran · {{ $byStage['rejected'] ?? 0 }} tidak lanjut</p></div>
            <div class="mt-6 space-y-3">
                @foreach ($funnel as $stage => $n)
                    @php $pct = $total ? max(2, round($n / $total * 100)) : 0; @endphp
                    <a href="{{ route('admin.pipeline') }}#{{ $stage }}" class="grid grid-cols-[92px_1fr_36px] items-center gap-3 text-sm">
                        <span class="text-muted">{{ \App\Models\Application::STAGES[$stage] }}</span>
                        <span class="h-7 overflow-hidden rounded-md bg-paper"><span @class(['block h-full rounded-md', 'bg-brand' => $stage !== 'hired', 'bg-apricot' => $stage === 'hired']) style="width: {{ $pct }}%"></span></span>
                        <span class="text-right font-semibold tabular-nums">{{ $n }}</span>
                    </a>
                @endforeach
            </div>
            <p class="mt-4 text-xs text-muted">Jumlah kandidat yang pernah mencapai tiap tahap.</p>
        </section>

        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Interview terjadwal</p>
            @forelse ($interviews as $a)
                <a href="{{ route('admin.applications.show', $a) }}" class="flex items-center gap-4 border-b border-line px-5 py-3.5 last:border-0 hover:bg-paper/60">
                    <span class="w-12 shrink-0 text-center leading-tight"><span class="block text-[10px] font-semibold uppercase text-muted">{{ $a->interview_at->translatedFormat('D') }}</span><span class="font-display text-xl">{{ $a->interview_at->format('j') }}</span></span>
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium">{{ $a->user->name }}</p><p class="truncate text-xs text-muted">{{ $a->vacancy->title }}</p></div>
                    <span class="text-xs tabular-nums text-muted">{{ $a->interview_at->format('H.i') }}</span>
                </a>
            @empty
                <x-empty title="Belum ada interview terjadwal" icon="calendar" />
            @endforelse
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Pelamar baru, belum ditinjau</p><a href="{{ route('admin.pipeline') }}" class="text-xs font-semibold text-brand">Pipeline →</a></div>
            @forelse ($fresh as $a)
                <a href="{{ route('admin.applications.show', $a) }}" class="flex items-center gap-3 border-b border-line px-5 py-3 last:border-0 hover:bg-paper/60">
                    <x-avatar :name="$a->user->name" size="size-8" />
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium">{{ $a->user->name }}</p><p class="truncate text-xs text-muted">{{ $a->vacancy->title }} · {{ $a->experience_years }} th pengalaman</p></div>
                    <span class="text-xs text-muted">{{ $a->created_at->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <x-empty title="Semua lamaran sudah ditinjau" icon="check" />
            @endforelse
        </section>
        <section class="panel overflow-x-auto">
            <table class="table">
                <thead><tr><th>Lowongan terpopuler</th><th class="text-right">Pelamar</th><th class="text-right">Aktif</th></tr></thead>
                <tbody>
                @foreach ($vacancies as $v)
                    <tr><td><a href="{{ route('admin.pipeline', ['vacancy' => $v->slug]) }}" class="font-medium hover:text-brand">{{ $v->title }}</a><p class="text-xs text-muted">{{ $v->department }}</p></td><td class="text-right tabular-nums">{{ $v->applications_count }}</td><td class="text-right tabular-nums">{{ $v->active_count }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.app>
