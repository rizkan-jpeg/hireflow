@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}HireFlow — karier & lowongan</title>
    <meta name="description" content="{{ $description ?? 'HireFlow: portal karier dan pelacakan kandidat. Proyek portofolio dengan data contoh.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper">
<p class="bg-side px-4 py-2 text-center text-[11px] tracking-wide text-side-ink/60">{{ config('kit.demo_notice') }}</p>
<header class="border-b border-line">
    <div class="mx-auto flex max-w-[1160px] items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="grid size-8 place-items-center rounded-full bg-brand font-display text-sm italic text-white">Hf</span>
            <span class="font-display text-xl font-semibold tracking-tight">HireFlow</span>
        </a>
        <nav class="flex items-center gap-1 text-sm sm:gap-6">
            <a href="{{ route('jobs.index') }}" @class(['hidden px-2 py-1 sm:inline', 'font-semibold text-brand' => request()->routeIs('jobs.*'), 'text-muted hover:text-ink' => ! request()->routeIs('jobs.*')])>Lowongan</a>
            <a href="{{ route('home') }}#cara-kerja" class="hidden px-2 py-1 text-muted hover:text-ink md:inline">Cara kerja</a>
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary btn-sm rounded-full px-4">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-2 py-1 text-muted hover:text-ink">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-full px-4">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@if (session("ok") || session("error"))<div class="mx-auto max-w-[1160px] px-6 pt-6 [&>div]:mb-0"><x-flash /></div>@endif
{{ $slot }}
<footer class="border-t border-line">
    <div class="mx-auto flex max-w-[1160px] flex-wrap items-center justify-between gap-3 px-6 py-8 text-xs text-muted">
        <p><span class="font-display text-sm text-ink">HireFlow</span> · proyek portofolio Laravel oleh Rizkan Aziz</p>
        <p>Foto: Unsplash · data contoh, bukan lowongan nyata</p>
    </div>
</footer>
</body>
</html>
