<x-layouts.app title="Lowongan">
    <x-page-header eyebrow="Rekrutmen" title="Lowongan" subtitle="Draf tidak tampil di halaman karier; lowongan ditutup tetap bisa dilihat tapi tidak menerima lamaran.">
        <x-slot:actions><a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary"><x-icon name="plus" /> Lowongan baru</a></x-slot:actions>
    </x-page-header>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.vacancies.index') }}" @class(['rounded-full px-3.5 py-1.5', 'bg-ink text-paper' => ! $status, 'border border-line bg-surface' => $status])>Semua</a>
        @foreach (\App\Models\Vacancy::STATUSES as $k => $l)
            <a href="{{ route('admin.vacancies.index', ['status' => $k]) }}" @class(['rounded-full px-3.5 py-1.5', 'bg-ink text-paper' => $status === $k, 'border border-line bg-surface' => $status !== $k])>{{ $l }}</a>
        @endforeach
    </div>
    <div class="panel overflow-x-auto">
        @if ($vacancies->isEmpty())
            <x-empty title="Belum ada lowongan" icon="briefcase" />
        @else
        <table class="table">
            <thead><tr><th>Posisi</th><th>Status</th><th>Ditutup</th><th class="text-right">Pelamar</th><th></th></tr></thead>
            <tbody>
            @foreach ($vacancies as $v)
                <tr>
                    <td><p class="font-semibold">{{ $v->title }}</p><p class="text-xs text-muted">{{ $v->department }} · {{ $v->location }} · {{ \App\Models\Vacancy::MODES[$v->work_mode] }}</p></td>
                    <td><x-badge :tone="['draft' => 'neutral', 'open' => 'ok', 'closed' => 'danger'][$v->status]">{{ \App\Models\Vacancy::STATUSES[$v->status] }}</x-badge></td>
                    <td class="text-sm text-muted">{{ $v->closes_at?->translatedFormat('j M Y') ?? '—' }}</td>
                    <td class="text-right tabular-nums"><a href="{{ route('admin.pipeline', ['vacancy' => $v->slug]) }}" class="hover:text-brand">{{ $v->applications_count }} <span class="text-xs text-muted">({{ $v->active_count }} aktif)</span></a></td>
                    <td class="whitespace-nowrap text-right">
                        @if ($v->status !== 'draft')<a href="{{ route('jobs.show', $v) }}" class="btn btn-ghost btn-sm" target="_blank">Lihat</a>@endif
                        <a href="{{ route('admin.vacancies.edit', $v) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.vacancies.destroy', $v) }}" class="inline" data-confirm="Hapus {{ $v->title }} beserta {{ $v->applications_count }} lamarannya?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-layouts.app>
