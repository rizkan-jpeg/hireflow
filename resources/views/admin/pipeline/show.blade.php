<x-layouts.app :title="$application->user->name">
    <a href="{{ route('admin.pipeline', ['vacancy' => $application->vacancy->slug]) }}" class="mb-4 inline-block text-sm text-muted hover:text-ink">← Pipeline {{ $application->vacancy->title }}</a>
    <div class="mb-8 flex flex-wrap items-center gap-4 fade-up">
        <x-avatar :name="$application->user->name" size="size-14" class="text-base" />
        <div class="flex-1">
            <h1 class="font-display text-3xl tracking-tight">{{ $application->user->name }}</h1>
            <p class="text-sm text-muted">{{ $application->vacancy->title }} · melamar {{ $application->created_at->translatedFormat('j M Y') }}</p>
        </div>
        <x-badge :tone="$application->tone()" class="text-sm">{{ $application->stageLabel() }}</x-badge>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <section class="panel p-6">
                <dl class="grid gap-4 text-sm sm:grid-cols-4">
                    <div><dt class="text-muted">Email</dt><dd class="truncate">{{ $application->user->email }}</dd></div>
                    <div><dt class="text-muted">Telepon</dt><dd>{{ $application->phone }}</dd></div>
                    <div><dt class="text-muted">Pengalaman</dt><dd>{{ $application->experience_years }} tahun</dd></div>
                    <div><dt class="text-muted">Ekspektasi</dt><dd>{{ $application->expected_salary ? rupiah($application->expected_salary) : '—' }}</dd></div>
                </dl>
                @if ($application->portfolio_url)<p class="mt-4 text-sm"><a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener" class="text-brand underline">{{ $application->portfolio_url }}</a></p>@endif
                <p class="eyebrow mt-6 mb-2">Surat pengantar</p>
                <p class="whitespace-pre-line font-display text-lg leading-relaxed text-ink/90">{{ $application->cover_letter }}</p>
            </section>
            <section class="panel p-6">
                <p class="eyebrow mb-5">Riwayat & catatan</p>
                <ol class="relative space-y-5 border-l border-line pl-6">
                    @foreach ($application->events as $e)
                        <li class="relative">
                            <span @class(['absolute -left-[29px] top-1 size-2.5 rounded-full border-2 border-surface', 'bg-apricot ring-1 ring-apricot' => $e->internal, 'bg-brand ring-1 ring-brand' => ! $e->internal])></span>
                            <p class="text-sm">{{ $e->note }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $e->created_at->translatedFormat('j M Y, H.i') }} @if ($e->internal)· <span class="font-medium text-warn">catatan internal</span>@endif</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside class="space-y-6">
            <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="panel grid gap-4 p-5">@csrf @method('PATCH')
                <p class="font-semibold">Perbarui kandidat</p>
                <x-field label="Tahap" name="stage" type="select" :options="\App\Models\Application::STAGES" :value="$application->stage" />
                <x-field label="Jadwal interview" name="interview_at" type="datetime-local" :value="$application->interview_at?->format('Y-m-d\TH:i')" hint="Wajib saat pindah ke Interview." />
                <div>
                    <p class="label">Nilai</p>
                    <div class="flex gap-1.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="flex-1"><input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" @checked(old('rating', $application->rating) == $i)><span class="block cursor-pointer rounded-lg border border-line py-2 text-center text-sm peer-checked:border-apricot peer-checked:bg-apricot/20 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-brand">{{ $i }}</span></label>
                        @endfor
                    </div>
                </div>
                <x-field label="Catatan" name="note" type="textarea" rows="3" placeholder="mis. Portofolio kuat di riset pengguna." />
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="internal" value="1" checked class="accent-brand"> Catatan internal (tidak terlihat kandidat)</label>
                <button class="btn btn-primary">Simpan</button>
            </form>
            @if ($others->isNotEmpty())
                <div class="panel p-5 text-sm">
                    <p class="eyebrow mb-3">Lamaran lain kandidat ini</p>
                    @foreach ($others as $o)
                        <a href="{{ route('admin.applications.show', $o) }}" class="flex items-center justify-between gap-2 py-1.5 hover:text-brand"><span class="truncate">{{ $o->vacancy->title }}</span><x-badge :tone="$o->tone()">{{ $o->stageLabel() }}</x-badge></a>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>
</x-layouts.app>
