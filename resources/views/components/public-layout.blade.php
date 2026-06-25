<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MACHO APP: MikroTik and AP chain monitoring for small ISPs.">
    @include('partials.pwa-head')
    <title>{{ $title ?? 'MACHO APP' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 font-sans text-slate-100 antialiased">
    <div class="min-h-screen overflow-hidden bg-[radial-gradient(circle_at_12%_-8%,rgba(34,211,238,.20),transparent_28rem),radial-gradient(circle_at_88%_6%,rgba(139,92,246,.18),transparent_30rem),linear-gradient(180deg,#07111f_0%,#0b1728_50%,#07111f_100%)]">
        <header class="relative z-10 mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-cyan-300 text-slate-950 shadow-lg shadow-cyan-500/20"><x-ui.icon name="network" class="h-5 w-5" /></span><span><span class="block text-sm font-black tracking-[.18em] text-white">MACHO</span><span class="block text-[10px] font-bold tracking-[.2em] text-cyan-300">APP</span></span></a>
            <nav class="hidden items-center gap-6 text-sm font-bold text-slate-300 md:flex"><a href="{{ route('features') }}" class="hover:text-cyan-200">Features</a><a href="{{ route('pricing') }}" class="hover:text-cyan-200">Pricing</a><a href="{{ route('about') }}" class="hover:text-cyan-200">About</a></nav>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="macho-primary-action px-3 py-2 text-xs">Open dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="macho-dark-action px-3 py-2 text-xs">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="macho-primary-action px-3 py-2 text-xs">Get started</a>
                    @endif
                @endauth
            </div>
        </header>
        {{ $slot }}
        <footer class="mx-auto max-w-7xl border-t border-white/10 px-5 py-8 text-xs text-slate-400 sm:px-8"><div class="flex flex-col justify-between gap-3 sm:flex-row"><p>© {{ now()->year }} MACHO APP. Operational visibility for small ISP networks.</p><p>Read-only discovery. Field-verified topology.</p></div></footer>
    </div>
</body>
</html>
