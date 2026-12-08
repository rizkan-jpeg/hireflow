<x-layouts.public title="Lowongan">
<main class="mx-auto max-w-[1160px] px-6 pt-14 pb-20">
    <h1 class="font-display text-5xl tracking-tight sm:text-6xl">Lowongan</h1>
    <p class="mt-3 max-w-lg text-muted">Posisi yang sedang dibuka. Klik untuk membaca detail dan mengirim lamaran.</p>

    <div class="mt-10 grid gap-10 lg:grid-cols-[220px_1fr]">
        <aside>
            <form method="GET" class="space-y-6">
                <div>
                    <label for="q" class="label">Cari</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="mis. designer">
                </div>
                <div>
                    <p class="label">Departemen</p>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('jobs.index', array_filter(['q' => $filters['q'] ?? null, 'mode' => $filters['mode'] ?? null])) }}" @class(['flex justify-between rounded-lg px-2 py-1.5', 'bg-brand text-white' => empty($filters['department']), 'hover:bg-ink/5' => ! empty($filters['department'])])>Semua <span>{{ $counts->sum() }}</span></a></li>
                        @foreach (\App\Models\Vacancy::DEPARTMENTS as $d)
                            @continue(! isset($counts[$d]))
                            <li><a href="{{ route('jobs.index', array_filter(['q' => $filters['q'] ?? null, 'mode' => $filters['mode'] ?? null, 'department' => $d])) }}" @class(['flex justify-between rounded-lg px-2 py-1.5', 'bg-brand text-white' => ($filters['department'] ?? null) === $d, 'hover:bg-ink/5' => ($filters['department'] ?? null) !== $d])>{{ $d }} <span class="opacity-70">{{ $counts[$d] }}</span></a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <label for="mode" class="label">Mode kerja</label>
                    <select id="mode" name="mode" class="input" data-autosubmit>
                        <option value="">Semua</option>
                        @foreach (\App\Models\Vacancy::MODES as $k => $l)<option value="{{ $k }}" @selected(($filters['mode'] ?? null) === $k)>{{ $l }}</option>@endforeach
                    </select>
                </div>
                @if (! empty($filters['department']))<input type="hidden" name="department" value="{{ $filters['department'] }}">@endif
                <button class="btn btn-ghost w-full">Terapkan</button>
            </form>
        </aside>
        <section>
            <p class="border-b border-ink pb-3 text-sm text-muted">{{ $vacancies->count() }} posisi</p>
            @forelse ($vacancies as $v)
                <x-job-row :vacancy="$v" />
            @empty
                <x-empty title="Tidak ada posisi yang cocok" icon="search">Coba hapus filter atau kata kunci.</x-empty>
            @endforelse
        </section>
    </div>
</main>
</x-layouts.public>
