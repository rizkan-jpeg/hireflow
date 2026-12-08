@props(['application', 'compact' => false])
@php
    $steps = array_slice(\App\Models\Application::STAGES, 0, 5, true);
    $current = $application->step();
    $rejected = $application->stage === 'rejected';
@endphp
<ol {{ $attributes->class(['grid grid-cols-5 gap-1.5']) }} aria-label="Tahap lamaran: {{ $application->stageLabel() }}">
    @foreach ($steps as $key => $label)
        @php $i = $loop->index; $done = ! $rejected && $i <= $current; @endphp
        <li>
            <span @class(['block h-1.5 rounded-full', 'bg-brand' => $done && $i < $current, 'bg-apricot' => $done && $i === $current, 'bg-ink/10' => ! $done])></span>
            @unless ($compact)
                <span @class(['mt-2 block text-[11px]', 'font-semibold text-ink' => $done && $i === $current, 'text-muted' => ! ($done && $i === $current)])>{{ $label }}</span>
            @endunless
        </li>
    @endforeach
</ol>
