@extends('layouts.app')

@php
    $formatMoney = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $formatPercent = fn ($value) => number_format((float) $value, 2, ',', '.').'%';
    $statusLabel = $job->status === 'completed' ? 'Selesai' : 'Estimasi';
    $statusTone = $job->status === 'completed'
        ? 'bg-emerald-400/15 text-emerald-100 border-emerald-400/20'
        : 'bg-amber-400/15 text-amber-100 border-amber-400/20';
@endphp

@section('content')
    <div class="space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <div class="flex flex-col gap-5">
                <div class="space-y-3">
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Detail Pekerjaan</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-semibold text-white">{{ $job->name }}</h1>
                        <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $statusTone }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <p class="text-sm leading-6 text-slate-300">
                        Dibuat {{ $job->created_at?->format('d M Y, H:i') }} · {{ $job->completed_at ? 'Ditutup '.$job->completed_at->format('d M Y, H:i') : 'Belum ditutup' }}
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                        Edit estimasi
                    </a>
                    @if ($job->status === 'completed')
                        <a href="{{ route('jobs.actuals.edit', $job) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Edit aktual
                        </a>
                        <a href="{{ route('jobs.actuals.edit', $job) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Hitung ulang
                        </a>
                    @else
                        <a href="{{ route('jobs.close.form', $job) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Tutup pekerjaan
                        </a>
                    @endif
                    <a href="#hapus-pekerjaan" class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 px-4 py-3 text-sm font-semibold text-rose-100 transition hover:bg-rose-400/10">
                        Hapus pekerjaan
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Informasi pekerjaan</p>
                <dl class="mt-4 space-y-3 text-sm text-slate-200">
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Nama</dt>
                        <dd class="font-medium text-white">{{ $job->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Status</dt>
                        <dd class="font-medium text-white">{{ $statusLabel }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt>Mata uang</dt>
                        <dd class="font-medium text-white">{{ $job->currency_code }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Ringkasan penawaran dan pajak</p>
                <dl class="mt-4 space-y-3 text-sm text-slate-200">
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Harga penawaran</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->quote_price) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Pajak</dt>
                        <dd class="font-medium text-white">{{ $job->tax_label }} {{ $formatPercent($job->tax_percent) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt>Total tagihan</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->total_invoice_amount) }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Hasil estimasi</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($job->estimated_profit) }}</p>
                <p class="mt-1 text-sm text-slate-300">Laba estimasi</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Margin estimasi</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatPercent($job->estimated_margin_percent) }}</p>
                <p class="mt-1 text-sm text-slate-300">Dari harga penawaran</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Penghasilan per jam</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($job->estimated_hourly_return) }}</p>
                <p class="mt-1 text-sm text-slate-300">Dibanding target</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total biaya</p>
                <p class="mt-3 text-2xl font-semibold text-white">{{ $formatMoney($job->estimated_total_cost) }}</p>
                <p class="mt-1 text-sm text-slate-300">Estimasi biaya keseluruhan</p>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Breakdown biaya estimasi</p>
                <dl class="mt-4 space-y-3 text-sm text-slate-200">
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Biaya tenaga kerja</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_labor_cost) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Biaya bahan</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_materials) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Biaya kendaraan</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_vehicle_cost) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Overhead</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_overhead_cost) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt>Biaya asisten</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_assistant_cost) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Ringkasan estimasi</p>
                <dl class="mt-4 space-y-3 text-sm text-slate-200">
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Pajak</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->tax_amount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Total tagihan</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->total_invoice_amount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                        <dt>Laba estimasi</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->estimated_profit) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt>Target per jam digunakan</dt>
                        <dd class="font-medium text-white">{{ $formatMoney($job->target_hourly_rate_used) }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        @if ($job->status === 'completed')
            <section class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Hasil aktual</p>
                    <dl class="mt-4 space-y-3 text-sm text-slate-200">
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Biaya aktual</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($job->actual_total_cost) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Laba aktual</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($job->actual_profit) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Margin aktual</dt>
                            <dd class="font-medium text-white">{{ $formatPercent($job->actual_margin_percent) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt>Penghasilan per jam aktual</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($job->actual_hourly_rate) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Perbandingan estimasi vs aktual</p>
                    <dl class="mt-4 space-y-3 text-sm text-slate-200">
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Selisih biaya</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($comparison['cost_delta'] ?? 0) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Selisih laba</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($comparison['profit_delta'] ?? 0) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-2">
                            <dt>Selisih penghasilan per jam</dt>
                            <dd class="font-medium text-white">{{ $formatMoney($comparison['hourly_delta'] ?? 0) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt>Selisih margin</dt>
                            <dd class="font-medium text-white">{{ $formatPercent($comparison['margin_delta'] ?? 0) }}</dd>
                        </div>
                    </dl>
                </div>
            </section>
        @endif

        <section id="hapus-pekerjaan" class="rounded-[2rem] border border-white/10 bg-slate-950/40 p-5 md:p-6">
            <div class="space-y-2">
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Actions</p>
                <h2 class="text-2xl font-semibold text-white">Kelola pekerjaan</h2>
                <p class="text-sm leading-6 text-slate-300">
                    Gunakan satu aksi utama di tiap layar untuk menjaga alur tetap sederhana di mobile.
                </p>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('jobs.edit', $job) }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 text-left transition hover:bg-white/10">
                    <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Estimasi</p>
                    <p class="mt-2 text-sm font-semibold text-white">Edit estimasi</p>
                    <p class="mt-1 text-sm leading-6 text-slate-300">Perbaiki data penawaran, bahan, atau overhead.</p>
                </a>

                @if ($job->status === 'completed')
                    <a href="{{ route('jobs.actuals.edit', $job) }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 text-left transition hover:bg-white/10">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Aktual</p>
                        <p class="mt-2 text-sm font-semibold text-white">Edit aktual</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Perbarui hasil aktual dan perbandingan.</p>
                    </a>
                    <a href="{{ route('jobs.actuals.edit', $job) }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 text-left transition hover:bg-white/10">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Rekalkulasi</p>
                        <p class="mt-2 text-sm font-semibold text-white">Hitung ulang</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Masuk ke layar edit aktual untuk menghitung ulang.</p>
                    </a>
                @else
                    <a href="{{ route('jobs.close.form', $job) }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 text-left transition hover:bg-white/10">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Aktual</p>
                        <p class="mt-2 text-sm font-semibold text-white">Tutup pekerjaan</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Masukkan hasil aktual dan simpan status selesai.</p>
                    </a>
                @endif

                <form method="POST" action="{{ route('jobs.destroy', $job) }}" class="rounded-2xl border border-rose-400/20 bg-rose-400/10 px-4 py-4">
                    @csrf
                    @method('DELETE')
                    <p class="text-xs uppercase tracking-[0.25em] text-rose-100/70">Delete</p>
                    <p class="mt-2 text-sm font-semibold text-white">Hapus pekerjaan</p>
                    <p class="mt-1 text-sm leading-6 text-rose-100/90">Job akan disembunyikan dari daftar default.</p>
                    <button type="submit" class="mt-4 inline-flex w-full items-center justify-center rounded-2xl bg-rose-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-400">
                        Hapus pekerjaan
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
