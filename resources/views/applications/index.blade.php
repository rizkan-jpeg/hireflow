<x-layouts.app title="Lamaran saya">
    <x-page-header eyebrow="Kandidat" title="Lamaran saya" subtitle="Semua posisi yang kamu lamar dan tahapnya saat ini.">
        <x-slot:actions><a href="{{ route('jobs.index') }}" class="btn btn-primary"><x-icon name="search" /> Cari lowongan</a></x-slot:actions>
    </x-page-header>
    <div class="panel divide-y divide-line">
        @forelse ($applications as $a)
            <a href="{{ route('applications.show', $a) }}" class="grid gap-4 p-5 transition hover:bg-paper/60 sm:grid-cols-[1fr_260px_auto] sm:items-center">
                <div>
                    <p class="font-display text-xl">{{ $a->vacancy->title }}</p>
                    <p class="text-xs text-muted">{{ $a->vacancy->department }} · dikirim {{ $a->created_at->translatedFormat('j M Y') }}</p>
                </div>
                @if ($a->stage === 'rejected')
                    <p class="text-xs text-muted">Proses dihentikan</p>
                @else
                    <x-stage-track :application="$a" compact />
                @endif
                <x-badge :tone="$a->tone()">{{ $a->stageLabel() }}</x-badge>
            </a>
        @empty
            <x-empty title="Belum ada lamaran" icon="briefcase">Mulai dari halaman lowongan.</x-empty>
        @endforelse
    </div>
</x-layouts.app>
