<x-layouts.app title="Pipeline kandidat">
    <x-page-header eyebrow="Rekrutmen" title="Pipeline kandidat" :subtitle="$vacancy ? $vacancy->title : 'Semua lowongan · diurutkan berdasarkan nilai'">
        <x-slot:actions>
            <form method="GET"><select name="vacancy" class="input min-w-[240px]" data-autosubmit aria-label="Filter lowongan">
                <option value="">Semua lowongan</option>
                @foreach ($vacancies as $v)<option value="{{ $v->slug }}" @selected($vacancy?->id === $v->id)>{{ $v->title }}</option>@endforeach
            </select></form>
        </x-slot:actions>
    </x-page-header>

    <div class="-mx-5 overflow-x-auto px-5 pb-4 lg:-mx-10 lg:px-10">
        <div class="grid min-w-[1180px] grid-cols-6 gap-3">
            @foreach (\App\Models\Application::STAGES as $stage => $label)
                @php $items = $applications[$stage] ?? collect(); @endphp
                <section id="{{ $stage }}" @class(['rounded-[var(--radius-panel)] p-2.5', 'bg-ink/[.04]' => $stage !== 'rejected', 'border border-dashed border-line' => $stage === 'rejected'])>
                    <header class="flex items-center justify-between px-1.5 pt-1 pb-3">
                        <p class="text-sm font-semibold">{{ $label }}</p>
                        <span class="rounded-full bg-surface px-2 text-xs tabular-nums text-muted">{{ $items->count() }}</span>
                    </header>
                    <div class="space-y-2">
                        @forelse ($items as $a)
                            <a href="{{ route('admin.applications.show', $a) }}" @class(['block rounded-xl border border-line bg-surface p-3 transition hover:border-brand/50 hover:shadow-sm', 'opacity-70' => $stage === 'rejected'])>
                                <div class="flex items-center gap-2.5">
                                    <x-avatar :name="$a->user->name" size="size-7" />
                                    <p class="min-w-0 truncate text-sm font-medium">{{ $a->user->name }}</p>
                                </div>
                                @unless ($vacancy)<p class="mt-2 truncate text-xs text-muted">{{ $a->vacancy->title }}</p>@endunless
                                <div class="mt-2.5 flex items-center justify-between text-[11px] text-muted">
                                    <x-rating :value="$a->rating" />
                                    @if ($stage === 'interview' && $a->interview_at)
                                        <span class="font-medium text-warn">{{ $a->interview_at->translatedFormat('j M, H.i') }}</span>
                                    @else
                                        <span>{{ $a->experience_years }} th · {{ $a->created_at->translatedFormat('j M') }}</span>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <p class="px-1.5 py-6 text-center text-xs text-muted">Kosong</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.app>
