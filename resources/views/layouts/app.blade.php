<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Forecast Calculator') }}</title>

    @if (! app()->environment('testing'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-full bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(16,185,129,0.18),_transparent_40%),radial-gradient(circle_at_bottom_right,_rgba(59,130,246,0.12),_transparent_30%)]">
        @php
            $authLinks = [
                ['label' => 'Dashboard', 'route' => 'dashboard'],
                ['label' => 'Pekerjaan Baru', 'route' => 'jobs.create'],
                ['label' => 'Daftar Pekerjaan', 'route' => 'jobs.index'],
                ['label' => 'Pengaturan', 'route' => 'settings.edit'],
                ['label' => 'Kalkulator', 'route' => 'calculator.index'],
            ];

            $guestLinks = [
                ['label' => 'Kalkulator', 'route' => 'calculator.index'],
                ['label' => 'Masuk', 'route' => 'login'],
                ['label' => 'Daftar', 'route' => 'register'],
            ];
        @endphp

        <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('calculator.index') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-400 text-sm font-black text-slate-950 shadow-lg shadow-emerald-500/20">FC</span>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-200/70">Mobile Profit</p>
                        <p class="text-sm font-semibold text-white">Kalkulator Pekerjaan</p>
                    </div>
                </a>

                @if (!($hideNavigation ?? false))
                    <div class="hidden items-center gap-2 md:flex">
                        @auth
                            @foreach ($authLinks as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="{{ request()->routeIs($item['route']) ? 'bg-white/12 text-white' : 'text-slate-200 hover:bg-white/10' }} rounded-full px-4 py-2 text-sm font-medium transition"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">
                                    Keluar
                                </button>
                            </form>
                        @else
                            @foreach ($guestLinks as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="{{ request()->routeIs($item['route']) ? 'bg-white/12 text-white' : 'text-slate-200 hover:bg-white/10' }} rounded-full px-4 py-2 text-sm font-medium transition"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        @endauth
                    </div>

                    <div class="flex items-center gap-2 md:hidden">
                        @auth
                            <a href="{{ route('jobs.create') }}" class="rounded-full bg-emerald-400 px-3 py-2 text-xs font-semibold text-slate-950">Baru</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-full border border-white/10 px-3 py-2 text-xs font-medium text-slate-200 transition hover:bg-white/10">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full px-3 py-2 text-xs font-medium text-slate-200 transition hover:bg-white/10">Masuk</a>
                            <a href="{{ route('register') }}" class="rounded-full bg-emerald-400 px-3 py-2 text-xs font-semibold text-slate-950">Daftar</a>
                        @endauth
                    </div>
                @endif
            </div>

            @if (!($hideNavigation ?? false))
                <div class="border-t border-white/10 md:hidden">
                    <div class="flex gap-2 overflow-x-auto px-4 py-3 sm:px-6">
                        @auth
                            @foreach ($authLinks as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="{{ request()->routeIs($item['route']) ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-100' : 'border-white/10 text-slate-200 hover:bg-white/10' }} whitespace-nowrap rounded-full border px-4 py-2 text-sm transition"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        @else
                            @foreach ($guestLinks as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="{{ request()->routeIs($item['route']) ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-100' : 'border-white/10 text-slate-200 hover:bg-white/10' }} whitespace-nowrap rounded-full border px-4 py-2 text-sm transition"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        @endauth
                    </div>
                </div>
            @endif
        </header>

        <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-100">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
