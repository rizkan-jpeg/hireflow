@props(['value' => null])
<span {{ $attributes->class(['inline-flex gap-0.5']) }} aria-label="Nilai {{ $value ?? 0 }} dari 5">
    @for ($i = 1; $i <= 5; $i++)<span @class(['size-1.5 rounded-full', 'bg-apricot' => $value && $i <= $value, 'bg-ink/12' => ! $value || $i > $value])></span>@endfor
</span>
