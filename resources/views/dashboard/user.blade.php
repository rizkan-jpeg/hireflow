<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Kandidat" :title="'Halo, '.Str::before(auth()->user()->name, ' ')" subtitle="Ringkasan lamaranmu hari ini." />

    @if ($next)
        <a href="{{ route('applications.show', $next) }}" class="mb-8 flex flex-wrap items-center gap-5 rounded-[var(--radius-panel)] bg-side p-6 text-side-ink fade-up">
            <span class="grid size-14 place-items-center rounded-2xl bg-apricot text-side"><span class="text-center leading-none"><span class="block text-[10px] font-semibold uppercase">{{ $next->interview_at->translatedFormat('M') }}</span><span class="font-display text-2xl">{{ $next->interview_at->format('j') }}</span></span></span>
            <div class="flex-1">
                <p class="text-xs uppercase tracking-[0.14em] text-apricot">Interview berikutnya</p>
                <p class="mt-1 font-display text-2xl">{{ $next->vacancy->title }}</p>
                <p class="text-sm text-side-ink/65">{{ $next->interview_at->translatedFormat('l, j F') }} · {{ $next->interview_at->format('H.i') }} WIB</p>
            </div>
            <span class="text-sm font-semibold">Detail →</span>
        </a>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Lamaran terbaru</p><a href="{{ route('applications.index') }}" class="text-xs font-semibold text-brand">Semua →</a></div>
            @forelse ($applications->take(5) as $a)
                <a href="{{ route('applications.show', $a) }}" class="block border-b border-line px-5 py-4 last:border-0 hover:bg-paper/60">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-medium">{{ $a->vacancy->title }}</p>
                        <x-badge :tone="$a->tone()">{{ $a->stageLabel() }}</x-badge>
                    </div>
                    @if ($a->stage !== 'rejected')<x-stage-track :application="$a" compact class="mt-3" />@endif
                </a>
            @empty
                <x-empty title="Belum ada lamaran" icon="briefcase">Lowongan yang cocok ada di kanan.</x-empty>
            @endforelse
        </section>
        <section>
            <p class="eyebrow mb-3">Mungkin cocok untukmu</p>
            <div class="border-t border-ink">
                @forelse ($suggested as $v)
                    <a href="{{ route('jobs.show', $v) }}" class="block border-b border-line py-4 hover:text-brand">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brand">{{ $v->department }}</p>
                        <p class="font-display text-xl">{{ $v->title }}</p>
                        <p class="text-xs text-muted">{{ $v->location }} · {{ \App\Models\Vacancy::MODES[$v->work_mode] }}</p>
                    </a>
                @empty
                    <p class="py-4 text-sm text-muted">Kamu sudah melamar semua posisi yang dibuka.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
