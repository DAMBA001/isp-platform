<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('partials.pwa-head')

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="macho-app-shell macho-grid-depth min-h-screen flex flex-col items-center justify-center px-4 py-8">
            <div class="mb-6 text-center">
                <a href="/" class="inline-flex items-center justify-center rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                    <x-application-logo class="h-14 w-14 fill-current text-cyan-300" />
                </a>
                <h1 class="mt-5 text-3xl font-black tracking-tight text-white">MACHO APP</h1>
                <p class="mt-2 text-sm font-medium text-slate-300">
                    MikroTik and AP chain monitoring for small ISPs
                </p>
            </div>

            <div class="macho-purple-glow w-full max-w-md overflow-hidden rounded-2xl border border-violet-200/30 bg-white/95 px-6 py-6 shadow-2xl shadow-slate-950/30 backdrop-blur">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
