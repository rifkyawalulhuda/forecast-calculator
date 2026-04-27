@php
    $formatMoney = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $assistantMethod = $job->assistant_method ?? 'daily';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5 rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 backdrop-blur-md md:p-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="space-y-2">
        <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">{{ $eyebrow ?? 'Aktual Pekerjaan' }}</p>
        <h2 class="text-2xl font-semibold text-white">{{ $heading ?? 'Simpan hasil aktual' }}</h2>
        <p class="text-sm leading-6 text-slate-300">
            {{ $description ?? 'Jika overhead aktual tidak diisi, sistem memakai overhead estimasi. Semua hasil actual dihitung ulang oleh backend.' }}
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Jam kerja aktual</span>
            <input type="number" name="actual_labor_hours" value="{{ old('actual_labor_hours', $job?->actual_labor_hours) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Biaya bahan aktual</span>
            <input type="number" name="actual_materials" value="{{ old('actual_materials', $job?->actual_materials) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Jarak tempuh aktual KM</span>
            <input type="number" name="actual_distance_km" value="{{ old('actual_distance_km', $job?->actual_distance_km) }}" required min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
        </label>

        <label class="block space-y-2">
            <span class="text-sm font-medium text-slate-200">Overhead aktual</span>
            <input type="number" name="actual_overhead_cost" value="{{ old('actual_overhead_cost', $job?->actual_overhead_cost) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Kosongkan untuk pakai overhead estimasi">
        </label>
    </div>

    @if ($job->assistant_required)
        @if ($assistantMethod === 'daily')
            <label class="block space-y-2">
                <span class="text-sm font-medium text-slate-200">Jumlah hari asisten aktual</span>
                <input type="number" name="assistant_actual_days" value="{{ old('assistant_actual_days', $job?->assistant_actual_days) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
            </label>
        @else
            <label class="block space-y-2">
                <span class="text-sm font-medium text-slate-200">Jumlah jam asisten aktual</span>
                <input type="number" name="assistant_actual_hours" value="{{ old('assistant_actual_hours', $job?->assistant_actual_hours) }}" min="0" step="0.01" inputmode="decimal" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20">
            </label>
        @endif
    @else
        <div class="rounded-3xl border border-white/10 bg-white/5 p-4 text-sm leading-6 text-slate-300">
            Job ini tidak memakai asisten.
        </div>
    @endif

    <div class="rounded-3xl border border-white/10 bg-white/5 p-4 text-sm leading-6 text-slate-300">
        <p class="font-medium text-white">Catatan</p>
        <p class="mt-1">Biaya asisten dihitung berdasarkan metode <span class="font-semibold text-emerald-200">{{ $assistantMethod === 'daily' ? 'harian' : 'per jam' }}</span> yang sudah tersimpan di job.</p>
        <p class="mt-1">Jika Anda kosongkan overhead aktual, backend akan memakai overhead estimasi.</p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
            {{ $submitLabel ?? 'Simpan aktual' }}
        </button>
        <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
            Kembali
        </a>
    </div>
</form>
