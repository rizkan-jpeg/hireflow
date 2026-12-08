<x-layouts.app :title="$application->vacancy->title">
    <x-page-header eyebrow="Lamaran" :title="$application->vacancy->title" :subtitle="$application->vacancy->department.' · '.$application->vacancy->location">
        <x-slot:actions>
            <a href="{{ route('jobs.show', $application->vacancy) }}" class="btn btn-ghost">Lihat lowongan</a>
            @if (in_array($application->stage, ['applied', 'screening']))
                <form method="POST" action="{{ route('applications.destroy', $application) }}" data-confirm="Tarik lamaran untuk {{ $application->vacancy->title }}?">@csrf @method('DELETE')<button class="btn btn-danger">Tarik lamaran</button></form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <section class="panel p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="eyebrow">Status sekarang</p>
                    <x-badge :tone="$application->tone()">{{ $application->stageLabel() }}</x-badge>
                </div>
                <p class="mt-3 font-display text-2xl leading-snug">{{ \App\Models\Application::CANDIDATE_COPY[$application->stage] }}</p>
                @if ($application->stage !== 'rejected')<x-stage-track :application="$application" class="mt-6" />@endif
                @if ($application->stage === 'interview' && $application->interview_at)
                    <div class="mt-6 flex items-center gap-4 rounded-xl bg-apricot/15 px-5 py-4">
                        <x-icon name="calendar" class="size-5 text-warn" />
                        <div><p class="text-sm font-semibold">{{ $application->interview_at->translatedFormat('l, j F Y') }}</p><p class="text-sm text-muted">Pukul {{ $application->interview_at->format('H.i') }} WIB · undangan video dikirim ke email</p></div>
                    </div>
                @endif
            </section>
            <section class="panel p-6">
                <p class="eyebrow mb-5">Riwayat</p>
                <ol class="relative space-y-6 border-l border-line pl-6">
                    @foreach ($application->events as $e)
                        <li class="relative">
                            <span class="absolute -left-[29px] top-1 size-2.5 rounded-full border-2 border-surface bg-brand ring-1 ring-brand"></span>
                            <p class="text-sm">{{ $e->note }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $e->created_at->translatedFormat('j M Y, H.i') }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
        <aside class="panel h-fit p-6 text-sm">
            <p class="eyebrow mb-4">Data yang kamu kirim</p>
            <dl class="space-y-3">
                <div><dt class="text-muted">Telepon</dt><dd>{{ $application->phone }}</dd></div>
                <div><dt class="text-muted">Pengalaman</dt><dd>{{ $application->experience_years }} tahun</dd></div>
                @if ($application->expected_salary)<div><dt class="text-muted">Gaji diharapkan</dt><dd>{{ rupiah($application->expected_salary) }}</dd></div>@endif
                @if ($application->portfolio_url)<div><dt class="text-muted">Portofolio</dt><dd class="truncate"><a href="{{ $application->portfolio_url }}" class="text-brand underline" rel="noopener" target="_blank">{{ $application->portfolio_url }}</a></dd></div>@endif
                <div><dt class="text-muted">Surat pengantar</dt><dd class="mt-1 whitespace-pre-line leading-relaxed text-ink/85">{{ $application->cover_letter }}</dd></div>
            </dl>
        </aside>
    </div>
</x-layouts.app>
