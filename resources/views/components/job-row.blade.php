@props(['vacancy'])
<a href="{{ route('jobs.show', $vacancy) }}" class="group grid gap-3 border-b border-line py-6 transition sm:grid-cols-[1fr_auto] sm:items-center">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand">{{ $vacancy->department }}</p>
        <h3 class="mt-1.5 font-display text-[26px] leading-tight tracking-tight group-hover:underline group-hover:decoration-apricot group-hover:decoration-2 group-hover:underline-offset-4">{{ $vacancy->title }}</h3>
        <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted">
            <span class="inline-flex items-center gap-1.5"><x-icon name="map" class="size-3.5" />{{ $vacancy->location }}</span>
            <span>{{ \App\Models\Vacancy::MODES[$vacancy->work_mode] }}</span>
            <span>{{ \App\Models\Vacancy::TYPES[$vacancy->type] }}</span>
            @if ($vacancy->salaryLabel())<span class="text-ink/80">{{ $vacancy->salaryLabel() }}</span>@endif
        </p>
    </div>
    <span class="inline-flex items-center gap-2 text-sm font-semibold text-brand">Lihat posisi <x-icon name="arrow" class="size-4 transition group-hover:translate-x-1" /></span>
</a>
