@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Pengaturan</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Atur preferensi dasar Anda</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Nilai di halaman ini dipakai sebagai default untuk kalkulator dan pekerjaan berikutnya.
            </p>
            <div class="mt-4 grid gap-2 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 text-sm text-slate-200">Currency default: <span class="font-semibold text-white">IDR / Rupiah</span></div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 text-sm text-slate-200">Pajak default: <span class="font-semibold text-white">PPN 11%</span></div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 text-sm text-slate-200">Jarak tempuh: <span class="font-semibold text-white">KM</span></div>
            </div>
        </section>

        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf

            <section class="grid gap-4 rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 md:p-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-emerald-200/70">Dasar</p>
                    <h2 class="mt-2 text-lg font-semibold text-white">Mata uang dan pajak</h2>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Currency</span>
                        <select name="currency_code" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400">
                            @foreach (['IDR' => 'IDR / Rupiah', 'USD' => 'USD / US Dollar', 'SGD' => 'SGD / Singapore Dollar', 'MYR' => 'MYR / Malaysian Ringgit', 'AUD' => 'AUD / Australian Dollar', 'GBP' => 'GBP / British Pound', 'EUR' => 'EUR / Euro'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('currency_code', $settings->currency_code) === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Negara pajak</span>
                        <input
                            type="text"
                            name="tax_country_code"
                            value="{{ old('tax_country_code', $settings->tax_country_code) }}"
                            maxlength="2"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm uppercase text-white outline-none focus:border-emerald-400"
                            placeholder="ID"
                        >
                        <p class="text-sm leading-6 text-slate-400">Kode 2 huruf, misalnya <span class="font-medium text-slate-200">ID</span> untuk Indonesia.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Jenis pajak</span>
                        <input
                            type="text"
                            name="tax_label"
                            value="{{ old('tax_label', $settings->tax_label) }}"
                            maxlength="20"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="PPN"
                        >
                        <p class="text-sm leading-6 text-slate-400">Dipakai di job dan kalkulator sebagai nama pajak yang ditampilkan ke user.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Tarif pajak efektif</span>
                        <input
                            type="number"
                            name="default_tax_percent"
                            value="{{ old('default_tax_percent', $settings->default_tax_percent) }}"
                            min="0"
                            step="0.01"
                            required
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="11"
                        >
                        <p class="text-sm leading-6 text-slate-400">Pakai angka efektif untuk menghitung nominal pajak pada total tagihan.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Tarif pajak teknis</span>
                        <input
                            type="number"
                            name="tax_technical_rate"
                            value="{{ old('tax_technical_rate', $settings->tax_technical_rate) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="12"
                        >
                        <p class="text-sm leading-6 text-slate-400">Opsional. Cocok jika Anda butuh rate teknis lain di luar tarif efektif.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">DPP multiplier</span>
                        <input
                            type="number"
                            name="tax_dpp_multiplier"
                            value="{{ old('tax_dpp_multiplier', $settings->tax_dpp_multiplier) }}"
                            min="0"
                            step="0.0000001"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0.9166667"
                        >
                        <p class="text-sm leading-6 text-slate-400">Dipakai untuk menyesuaikan basis pengenaan pajak bila diperlukan.</p>
                    </label>
                </div>

                <label class="flex items-start gap-3 rounded-2xl border border-white/10 bg-slate-900/60 px-4 py-3 text-sm text-slate-200">
                    <input type="hidden" name="use_country_default_tax" value="0">
                    <input
                        type="checkbox"
                        name="use_country_default_tax"
                        value="1"
                        @checked(old('use_country_default_tax', $settings->use_country_default_tax))
                        class="mt-1 h-4 w-4 rounded border-white/20 bg-slate-950 text-emerald-400 focus:ring-emerald-400"
                    >
                    <span>Gunakan pajak default negara</span>
                </label>
                <p class="text-sm leading-6 text-slate-400">Jika aktif, rate pajak default negara dipakai sebagai referensi utama.</p>
            </section>

            <section class="grid gap-4 rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 md:p-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-emerald-200/70">Operasional</p>
                    <h2 class="mt-2 text-lg font-semibold text-white">Target dan overhead</h2>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Target penghasilan per jam</span>
                        <input
                            type="number"
                            name="target_hourly_rate"
                            value="{{ old('target_hourly_rate', $settings->target_hourly_rate) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0"
                        >
                        <p class="text-sm leading-6 text-slate-400">Angka minimum yang ingin Anda hasilkan dari setiap jam kerja.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Biaya kendaraan per KM</span>
                        <input
                            type="number"
                            name="vehicle_cost_per_km"
                            value="{{ old('vehicle_cost_per_km', $settings->vehicle_cost_per_km) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0"
                        >
                        <p class="text-sm leading-6 text-slate-400">Perkiraan biaya bahan bakar, servis, dan penggunaan kendaraan untuk setiap kilometer.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Overhead bulanan</span>
                        <input
                            type="number"
                            name="monthly_overhead"
                            value="{{ old('monthly_overhead', $settings->monthly_overhead) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0"
                        >
                        <p class="text-sm leading-6 text-slate-400">Biaya tetap bisnis seperti alat kerja, sewa, internet, software, administrasi, dan biaya operasional lain.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Jumlah pekerjaan per bulan</span>
                        <input
                            type="number"
                            name="jobs_per_month"
                            value="{{ old('jobs_per_month', $settings->jobs_per_month) }}"
                            min="1"
                            step="1"
                            inputmode="numeric"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="1"
                        >
                        <p class="text-sm leading-6 text-slate-400">Dipakai untuk membagi overhead bulanan ke estimasi per pekerjaan. Minimal 1.</p>
                    </label>
                </div>
            </section>

            <section class="grid gap-4 rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 md:p-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-emerald-200/70">Asisten</p>
                    <h2 class="mt-2 text-lg font-semibold text-white">Tarif asisten default</h2>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Tarif asisten per hari</span>
                        <input
                            type="number"
                            name="assistant_daily_rate"
                            value="{{ old('assistant_daily_rate', $settings->assistant_daily_rate) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0"
                        >
                        <p class="text-sm leading-6 text-slate-400">Dipakai saat pekerjaan memakai asisten dengan metode harian.</p>
                    </label>

                    <label class="block space-y-2">
                        <span class="text-sm font-medium text-slate-200">Tarif asisten per jam</span>
                        <input
                            type="number"
                            name="assistant_hourly_rate"
                            value="{{ old('assistant_hourly_rate', $settings->assistant_hourly_rate) }}"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                            placeholder="0"
                        >
                        <p class="text-sm leading-6 text-slate-400">Dipakai saat pekerjaan memakai asisten dengan metode per jam.</p>
                    </label>
                </div>
            </section>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-300">Pajak ditambahkan ke total tagihan, tetapi tidak dihitung sebagai laba.</p>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
