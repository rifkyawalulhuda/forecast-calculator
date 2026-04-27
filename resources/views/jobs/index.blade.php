@extends('layouts.app')

@php
    $formatMoney = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $statusLabel = fn ($value) => $value === 'completed' ? 'Selesai' : 'Estimasi';
@endphp

@section('content')
    <div class="space-y-6">
        <section class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="space-y-2">
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Daftar Pekerjaan</p>
                    <h1 class="text-2xl font-semibold text-white">Semua job milik Anda</h1>
                    <p class="text-sm leading-6 text-slate-300">
                        Daftar ini hanya menampilkan job aktif milik user login. Job yang dihapus tidak muncul di sini.
                    </p>
                </div>

                <a href="{{ route('jobs.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                    Pekerjaan Baru
                </a>
            </div>

            <form method="GET" action="{{ route('jobs.index') }}" class="mt-6 grid gap-3 md:grid-cols-[1fr_220px_auto]">
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama pekerjaan" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400">
                <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400">
                    <option value="">Semua status</option>
                    <option value="estimated" @selected(($filters['status'] ?? '') === 'estimated')>Estimasi</option>
                    <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Selesai</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                        Filter
                    </button>
                    @if (! empty($filters['search']) || ! empty($filters['status']))
                        <a href="{{ route('jobs.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        @if ($jobs->count() > 0)
            <section class="grid gap-4">
                @foreach ($jobs as $job)
                    <article class="rounded-3xl border border-white/10 bg-slate-900/60 p-5 shadow-2xl shadow-black/10">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="text-xl font-semibold text-white">{{ $job->name }}</h2>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $job->status === 'completed' ? 'bg-emerald-400/15 text-emerald-100' : 'bg-amber-400/15 text-amber-100' }}">
                                        {{ $statusLabel($job->status) }}
                                    </span>
                                </div>
                                <p class="text-sm leading-6 text-slate-300">
                                    Penawaran {{ $formatMoney($job->quote_price) }} · Laba estimasi {{ $formatMoney($job->estimated_profit) }} · {{ $job->created_at?->format('d M Y') }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('jobs.show', $job) }}" class="rounded-full bg-emerald-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                                    Buka detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                {{ $jobs->links() }}
            </div>
        @else
            <section class="rounded-3xl border border-white/10 bg-slate-900/60 p-6 text-sm leading-6 text-slate-300">
                <p class="text-base font-semibold text-white">Belum ada pekerjaan.</p>
                <p class="mt-2">Buat job pertama Anda untuk mulai menyimpan estimasi dan hasil aktual.</p>
                <a href="{{ route('jobs.create') }}" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                    Pekerjaan Baru
                </a>
            </section>
        @endif
    </div>
@endsection
