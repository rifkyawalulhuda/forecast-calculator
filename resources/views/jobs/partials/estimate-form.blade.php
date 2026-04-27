@php
    $useDefaultOverhead = filter_var(old('use_default_overhead', $job?->use_default_overhead ?? true), FILTER_VALIDATE_BOOLEAN);
    $assistantRequired = filter_var(old('assistant_required', $job?->assistant_required ?? false), FILTER_VALIDATE_BOOLEAN);
    $assistantMethod = old('assistant_method', $job?->assistant_method ?? 'daily');
    $formatMoney = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="space-y-5 rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 backdrop-blur-md md:p-6"
    x-data="{ useDefaultOverhead: @js($useDefaultOverhead), assistantRequired: @js($assistantRequired), assistantMethod: @js($assistantMethod) }"
>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="space-y-2">
        <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">{{ $eyebrow ?? 'Estimasi Pekerjaan' }}</p>
        <h2 class="text-2xl font-semibold text-white">{{ $heading ?? 'Simpan estimasi pekerjaan' }}</h2>
        <p class="text-sm leading-6 text-slate-300">
            {{ $description ?? 'Gunakan pengaturan Anda sebagai default. Semua hasil dihitung ulang oleh backend ketika disimpan.' }}
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <label class="block space-y-2 md:col-span-2">
            <span class="text-sm font-medium text-slate-200">Nama pekerjaan</span>
            <input type="text" name="name" value="{{ old('name', $job?->name) }}" required maxlength="255" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Contoh: Renovasi kamar mandi">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Harga penawaran sebelum pajak</span>
            <input type="number" name="quote_price" value="{{ old('quote_price', $job?->quote_price) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="2500000">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Persentase pajak</span>
            <input type="number" name="tax_percent" value="{{ old('tax_percent', $job?->tax_percent ?? $settings->default_tax_percent) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="11">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Estimasi jam kerja</span>
            <input type="number" name="estimated_labor_hours" value="{{ old('estimated_labor_hours', $job?->estimated_labor_hours) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="10">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Estimasi biaya bahan</span>
            <input type="number" name="estimated_materials" value="{{ old('estimated_materials', $job?->estimated_materials) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="500000">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Estimasi jarak tempuh KM</span>
            <input type="number" name="estimated_distance_km" value="{{ old('estimated_distance_km', $job?->estimated_distance_km) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="20">
        </label>
    </div>

    <section class="rounded-3xl border border-white/10 bg-slate-950/40 p-4">
        <div class="flex items-start gap-3">
            <input type="hidden" name="use_default_overhead" value="0">
            <input type="checkbox" name="use_default_overhead" value="1" x-model="useDefaultOverhead" {{ $useDefaultOverhead ? 'checked' : '' }} class="mt-1 h-4 w-4 rounded border-white/20 bg-slate-950 text-emerald-400 focus:ring-emerald-400">
            <div class="space-y-1">
                <p class="text-sm font-medium text-slate-200">Pakai overhead default dari pengaturan</p>
                <p class="text-sm leading-6 text-slate-400">
                    Jika aktif, overhead dihitung otomatis dari overhead bulanan dibagi jumlah pekerjaan per bulan.
                </p>
            </div>
        </div>

        <div x-show="!useDefaultOverhead" class="mt-4">
            <label class="block space-y-2">
                <span class="text-sm font-medium text-slate-200">Overhead custom jika override</span>
                <input type="number" name="custom_overhead_amount" value="{{ old('custom_overhead_amount', $job?->estimated_overhead_cost) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="150000">
            </label>
        </div>
    </section>

    <section class="rounded-3xl border border-white/10 bg-slate-950/40 p-4">
        <div class="flex items-start gap-3">
            <input type="hidden" name="assistant_required" value="0">
            <input type="checkbox" name="assistant_required" value="1" x-model="assistantRequired" {{ $assistantRequired ? 'checked' : '' }} class="mt-1 h-4 w-4 rounded border-white/20 bg-slate-950 text-emerald-400 focus:ring-emerald-400">
            <div class="space-y-1">
                <p class="text-sm font-medium text-slate-200">Pakai asisten</p>
                <p class="text-sm leading-6 text-slate-400">
                    Tarif asisten mengikuti Pengaturan. Pilih metode harian atau per jam, lalu isi durasinya.
                </p>
            </div>
        </div>

        <div x-show="assistantRequired" class="mt-4 grid gap-4 md:grid-cols-2">
            <label class="block space-y-2">
                <span class="text-sm font-medium text-slate-200">Metode asisten</span>
                <select name="assistant_method" x-model="assistantMethod" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
                    <option value="daily">Harian</option>
                    <option value="hourly">Per jam</option>
                </select>
            </label>

            <div class="rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3 text-sm leading-6 text-slate-300">
                <p class="font-medium text-white">Tarif default dari pengaturan</p>
                <p class="mt-1">Harian: {{ $formatMoney($settings->assistant_daily_rate ?? 0) }}</p>
                <p>Per jam: {{ $formatMoney($settings->assistant_hourly_rate ?? 0) }}</p>
            </div>

            <label x-show="assistantMethod === 'daily'" class="block space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-200">Jumlah hari asisten</span>
                <input type="number" name="assistant_estimated_days" value="{{ old('assistant_estimated_days', $job?->assistant_estimated_days) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="2">
            </label>

            <label x-show="assistantMethod === 'hourly'" class="block space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-200">Jumlah jam asisten</span>
                <input type="number" name="assistant_estimated_hours" value="{{ old('assistant_estimated_hours', $job?->assistant_estimated_hours) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="6">
            </label>
        </div>
    </section>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
            {{ $submitLabel ?? 'Simpan' }}
        </button>
        <a href="{{ route('jobs.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
            Kembali
        </a>
    </div>
</form>
