<x-layouts.public :title="$vacancy->title" :description="$vacancy->summary">
<main class="mx-auto max-w-[1160px] px-6 pt-10 pb-20">
    <a href="{{ route('jobs.index') }}" class="text-sm text-muted hover:text-ink">← Semua lowongan</a>
    <div class="mt-6 grid gap-12 lg:grid-cols-[1fr_320px]">
        <article>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand">{{ $vacancy->department }}</p>
            <h1 class="mt-2 font-display text-5xl leading-[1.05] tracking-tight">{{ $vacancy->title }}</h1>
            <p class="mt-6 text-lg leading-relaxed text-ink/85">{{ $vacancy->summary }}</p>
            @foreach (['responsibilities' => 'Yang akan kamu kerjakan', 'requirements' => 'Yang kami cari'] as $field => $heading)
                <h2 class="mt-12 font-display text-2xl">{{ $heading }}</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ($vacancy->lines($field) as $line)
                        <li class="flex gap-3 leading-relaxed"><span class="mt-2.5 size-1.5 shrink-0 rounded-full bg-apricot"></span>{{ $line }}</li>
                    @endforeach
                </ul>
            @endforeach
        </article>
        <aside class="lg:sticky lg:top-6 lg:self-start">
            <div class="panel p-6">
                <dl class="space-y-4 text-sm">
                    @foreach ([['Lokasi', $vacancy->location], ['Mode kerja', \App\Models\Vacancy::MODES[$vacancy->work_mode]], ['Tipe', \App\Models\Vacancy::TYPES[$vacancy->type]], ['Gaji', $vacancy->salaryLabel() ?? 'Dibahas saat interview'], ['Ditutup', $vacancy->closes_at?->translatedFormat('j F Y') ?? 'Sampai terisi']] as [$k, $val])
                        <div class="flex justify-between gap-4 border-b border-line pb-3 last:border-0 last:pb-0"><dt class="text-muted">{{ $k }}</dt><dd class="text-right font-medium">{{ $val }}</dd></div>
                    @endforeach
                </dl>
                <div class="mt-6">
                    @if ($applied)
                        <a href="{{ route('applications.show', $applied) }}" class="btn btn-ghost w-full">Lamaran kamu: {{ $applied->stageLabel() }}</a>
                    @elseif (! $vacancy->isAcceptingApplications())
                        <p class="rounded-lg bg-ink/5 px-4 py-3 text-center text-sm text-muted">Lowongan ini sudah ditutup.</p>
                    @elseif (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="btn btn-ghost w-full">Edit lowongan (admin)</a>
                    @else
                        <a href="{{ route('applications.create', $vacancy) }}" class="btn btn-primary w-full rounded-full py-3">Lamar posisi ini</a>
                        @guest<p class="mt-2 text-center text-xs text-muted">Kamu akan diminta masuk atau daftar dulu.</p>@endguest
                    @endif
                </div>
            </div>
            @if ($related->isNotEmpty())
                <p class="eyebrow mt-8 mb-2">Posisi lain di {{ $vacancy->department }}</p>
                @foreach ($related as $r)
                    <a href="{{ route('jobs.show', $r) }}" class="block border-b border-line py-3 hover:text-brand"><span class="font-display text-lg">{{ $r->title }}</span><span class="block text-xs text-muted">{{ $r->location }} · {{ \App\Models\Vacancy::MODES[$r->work_mode] }}</span></a>
                @endforeach
            @endif
        </aside>
    </div>
</main>
</x-layouts.public>
