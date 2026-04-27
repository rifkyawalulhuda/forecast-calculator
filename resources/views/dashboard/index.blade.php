@extends('layouts.app')

@php
    $formatMoney = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $formatInteger = fn ($value) => number_format((int) $value, 0, ',', '.');
    $statusLabel = fn ($value) => $value === 'completed' ? 'Selesai' : 'Estimasi';
    $hasFilters = filled($filters['search'] ?? '') || filled($filters['status'] ?? '');
    $exportQuery = request()->only(['search', 'status']);
    $activeStatus = $filters['status'] ?? '';
    $activeSearch = $filters['search'] ?? '';
@endphp

@section('content')
    <div class="space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <div class="flex flex-col gap-5">
                <div class="space-y-3">
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Dashboard</p>
                    <h1 class="text-2xl font-semibold text-white sm:text-3xl">Ringkasan pekerjaan Anda</h1>
                    <p class="max-w-2xl text-sm leading-6 text-slate-300">
                        Lihat semua job aktif, KPI, pencarian, filter status, dan export dalam satu layar yang nyaman di mobile.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                        Pekerjaan Baru
                    </a>

                    <div x-data="{ open: false }" class="relative">
                        <button
                            type="button"
                            class="inline-flex w-full items-center justify-center rounded-2xl border border-white/10 bg-slate-950/60 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
                            @click="open = !open"
                        >
                            Export
                        </button>

                        <div x-cloak x-show="open" @click.outside="open = false" class="absolute right-0 top-full z-20 mt-2 w-full rounded-3xl border border-white/10 bg-slate-950/95 p-2 shadow-2xl shadow-black/30 backdrop-blur">
                            <a href="{{ route('jobs.export.xlsx', $exportQuery) }}" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium text-slate-100 transition hover:bg-white/10">
                                <span>Export XLSX</span>
                                <span class="text-xs text-slate-400">Excel</span>
                            </a>
                            <a href="{{ route('jobs.export.csv', $exportQuery) }}" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium text-slate-100 transition hover:bg-white/10">
                                <span>Export CSV</span>
                                <span class="text-xs text-slate-400">Sheets</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 px-4 py-3 text-sm text-slate-200 sm:col-span-2 xl:col-span-2">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Filter aktif</p>
                        <p class="mt-1 font-medium text-white">
                            {{ $activeSearch !== '' ? 'Pencarian: '.$activeSearch : 'Pencarian: semua' }} ·
                            {{ $activeStatus === 'estimated' ? 'Estimasi' : ($activeStatus === 'completed' ? 'Selesai' : 'Semua status') }}
                        </p>
                    </div>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="space-y-3">
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                    <div class="grid gap-3 md:grid-cols-[1fr_auto]">
                        <input
                            type="search"
                            name="search"
                            value="{{ $activeSearch }}"
                            placeholder="Cari nama pekerjaan..."
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20"
                        >
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="flex gap-2 overflow-x-auto pb-1">
                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">
                        <input type="hidden" name="status" value="">
                        <button type="submit" class="{{ $activeStatus === '' ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-100' : 'border-white/10 bg-white/5 text-slate-200 hover:bg-white/10' }} whitespace-nowrap rounded-full border px-4 py-2 text-sm font-medium transition">
                            Semua
                        </button>
                    </form>

                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">
                        <input type="hidden" name="status" value="estimated">
                        <button type="submit" class="{{ $activeStatus === 'estimated' ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-100' : 'border-white/10 bg-white/5 text-slate-200 hover:bg-white/10' }} whitespace-nowrap rounded-full border px-4 py-2 text-sm font-medium transition">
                            Estimasi
                        </button>
                    </form>

                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="{{ $activeStatus === 'completed' ? 'border-emerald-400/40 bg-emerald-400/15 text-emerald-100' : 'border-white/10 bg-white/5 text-slate-200 hover:bg-white/10' }} whitespace-nowrap rounded-full border px-4 py-2 text-sm font-medium transition">
                            Selesai
                        </button>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-slate-950/40 px-4 py-3 text-sm text-slate-300">
                        <span>Filter aktif sudah diterapkan ke daftar dan export.</span>
                        <a href="{{ route('dashboard') }}" class="font-semibold text-emerald-200 hover:text-emerald-100">Reset</a>
                    </div>
                @endif
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total jobs</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $formatInteger($kpis['total_jobs']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Jobs estimasi</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $formatInteger($kpis['estimated_jobs']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Jobs selesai</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $formatInteger($kpis['completed_jobs']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total laba aktual</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($kpis['total_actual_profit']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Rata-rata laba aktual</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($kpis['avg_actual_profit']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Rata-rata penghasilan per jam aktual</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($kpis['avg_actual_hourly_rate']) }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5 sm:col-span-2 xl:col-span-2">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total estimasi laba</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($kpis['total_estimated_profit']) }}</p>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Job Aktif</p>
                    <h2 class="mt-2 text-xl font-semibold text-white">Daftar pekerjaan</h2>
                </div>
                <a href="{{ route('jobs.index', request()->only(['search', 'status'])) }}" class="text-sm font-semibold text-emerald-200 hover:text-emerald-100">Lihat semua</a>
            </div>

            @if ($jobs->count() > 0)
                <div class="grid gap-4">
                    @foreach ($jobs as $job)
                        <article class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5 shadow-2xl shadow-black/10">
                            <div class="space-y-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="text-xl font-semibold text-white">{{ $job->name }}</h3>
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $job->status === 'completed' ? 'bg-emerald-400/15 text-emerald-100' : 'bg-amber-400/15 text-amber-100' }}">
                                                {{ $statusLabel($job->status) }}
                                            </span>
                                        </div>
                                        <p class="text-sm leading-6 text-slate-300">
                                            Dibuat {{ $job->created_at?->format('d M Y') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('jobs.show', $job) }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">
                                        Detail
                                    </a>
                                </div>

                                <dl class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">
                                        <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Harga penawaran</dt>
                                        <dd class="mt-2 text-sm font-semibold text-white">{{ $formatMoney($job->quote_price) }}</dd>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">
                                        <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Estimasi laba</dt>
                                        <dd class="mt-2 text-sm font-semibold text-white">{{ $formatMoney($job->estimated_profit) }}</dd>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">
                                        <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Laba aktual</dt>
                                        <dd class="mt-2 text-sm font-semibold text-white">{{ $job->status === 'completed' ? $formatMoney($job->actual_profit) : '-' }}</dd>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">
                                        <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Tanggal dibuat</dt>
                                        <dd class="mt-2 text-sm font-semibold text-white">{{ $job->created_at?->format('d M Y') }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-4">
                    {{ $jobs->links() }}
                </div>
            @else
                @if ($hasFilters)
                    <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-6 text-sm leading-6 text-slate-300">
                        <p class="text-base font-semibold text-white">Tidak ada pekerjaan yang cocok dengan pencarian Anda.</p>
                        <p class="mt-2">Coba ubah kata kunci atau status filter untuk melihat pekerjaan lain.</p>
                        <a href="{{ route('dashboard') }}" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                            Reset filter
                        </a>
                    </div>
                @else
                    <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-6 text-sm leading-6 text-slate-300">
                        <p class="text-base font-semibold text-white">Belum ada pekerjaan. Buat pekerjaan pertama Anda.</p>
                        <p class="mt-2">Setelah membuat job pertama, KPI dan daftar kartu akan muncul di dashboard ini.</p>
                        <a href="{{ route('jobs.create') }}" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                            Pekerjaan Baru
                        </a>
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection
