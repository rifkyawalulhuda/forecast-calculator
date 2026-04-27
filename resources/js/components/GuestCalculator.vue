<template>
    <section class="grid gap-5 xl:grid-cols-[minmax(0,1.08fr)_minmax(320px,0.92fr)]">
        <form
            ref="formRef"
            class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/75 shadow-2xl shadow-black/20 backdrop-blur-xl"
            @submit.prevent="submitCalculation"
        >
            <div class="border-b border-white/10 p-5 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="space-y-3">
                        <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Kalkulator Publik</p>
                        <div class="space-y-2">
                            <h2 class="text-2xl font-semibold leading-tight text-white sm:text-3xl">
                                Hitung profit tanpa login
                            </h2>
                            <p class="max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">
                                Isi estimasi pekerjaan sekali saja, lalu lihat hasil yang dihitung langsung oleh backend Laravel.
                                Vue hanya menampilkan input, loading, error, dan hasil dari response backend.
                            </p>
                        </div>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-100">
                        Source of truth backend
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-slate-200">
                        Rupiah tanpa desimal
                    </span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-slate-200">
                        Jarak tempuh dalam KM
                    </span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-slate-200">
                        Mobile-first
                    </span>
                </div>
            </div>

            <div
                v-if="message"
                class="border-b px-5 py-4 text-sm sm:px-6"
                :class="alertClass"
                role="status"
                aria-live="polite"
            >
                {{ message }}
            </div>

            <div class="space-y-5 p-5 sm:p-6">
                <section class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <div class="mb-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">Informasi pekerjaan</p>
                            <p class="mt-1 text-sm leading-6 text-slate-300">
                                Mulai dari nama pekerjaan dan harga penawaran. Nama pekerjaan boleh kosong.
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="space-y-2 md:col-span-2">
                            <span class="text-sm font-medium text-slate-200">Nama pekerjaan</span>
                            <input
                                v-model="form.name"
                                type="text"
                                :class="inputClass"
                                placeholder="Contoh: Renovasi kamar mandi"
                                autocomplete="off"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Harga penawaran</span>
                            <input
                                :value="quotePriceDisplay"
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                autocomplete="off"
                                :class="inputClass"
                                placeholder="2500000"
                                @input="handleQuotePriceInput"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Pajak %</span>
                            <input
                                v-model.number="form.tax_percent"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="11"
                            >
                        </label>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <div class="mb-4">
                        <p class="text-sm font-semibold text-white">Estimasi utama</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300">
                            Semua angka di bawah ini ikut dihitung oleh backend untuk menentukan laba dan margin.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Estimasi jam kerja</span>
                            <input
                                v-model.number="form.estimated_labor_hours"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="10"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Estimasi biaya bahan</span>
                            <input
                                v-model.number="form.estimated_materials"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="500000"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Estimasi jarak tempuh KM</span>
                            <input
                                v-model.number="form.estimated_distance_km"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="20"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Biaya kendaraan per KM</span>
                            <input
                                v-model.number="form.vehicle_cost_per_km"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="3000"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Target penghasilan per jam</span>
                            <input
                                v-model.number="form.target_hourly_rate"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="100000"
                            >
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Overhead</span>
                            <input
                                v-model.number="form.overhead_amount"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="150000"
                            >
                        </label>
                    </div>
                </section>

                <section class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-white">Asisten</p>
                            <p class="mt-1 text-sm leading-6 text-slate-300">
                                Aktifkan hanya jika pekerjaan ini memang butuh biaya asisten.
                            </p>
                        </div>

                        <label class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-slate-950/60 px-3 py-2 text-sm font-medium text-slate-200">
                            <span>Pakai asisten</span>
                            <input
                                v-model="form.assistant_required"
                                type="checkbox"
                                class="h-4 w-4 rounded border-white/20 bg-slate-950 text-emerald-400 focus:ring-emerald-400"
                            >
                        </label>
                    </div>

                    <div v-if="form.assistant_required" class="mt-5 grid gap-4 md:grid-cols-2">
                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Metode biaya asisten</span>
                            <select v-model="form.assistant_method" :class="inputClass">
                                <option value="daily">Harian</option>
                                <option value="hourly">Per jam</option>
                            </select>
                        </label>

                        <label class="space-y-2">
                            <span class="text-sm font-medium text-slate-200">Tarif asisten</span>
                            <input
                                v-model.number="form.assistant_rate"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="150000"
                            >
                        </label>

                        <label v-if="form.assistant_method === 'daily'" class="space-y-2 md:col-span-2">
                            <span class="text-sm font-medium text-slate-200">Jumlah hari asisten</span>
                            <input
                                v-model.number="form.assistant_estimated_days"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="2"
                            >
                        </label>

                        <label v-else class="space-y-2 md:col-span-2">
                            <span class="text-sm font-medium text-slate-200">Jumlah jam asisten</span>
                            <input
                                v-model.number="form.assistant_estimated_hours"
                                type="number"
                                min="0"
                                step="0.01"
                                inputmode="decimal"
                                :class="inputClass"
                                placeholder="6"
                            >
                        </label>
                    </div>

                    <div v-else class="mt-5 rounded-2xl border border-dashed border-white/10 bg-slate-950/50 px-4 py-4 text-sm leading-6 text-slate-300">
                        Aktifkan opsi ini jika Anda ingin memasukkan biaya asisten ke perhitungan.
                    </div>
                </section>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="isCalculating"
                    >
                        {{ isCalculating ? 'Menghitung...' : 'Hitung Laba' }}
                    </button>
                    <button
                        type="button"
                        class="inline-flex flex-1 items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-60"
                        @click="resetForm"
                        :disabled="isCalculating"
                    >
                        Reset formulir
                    </button>
                </div>
            </div>
        </form>

        <aside ref="resultRef" class="space-y-4 rounded-[2rem] border border-white/10 bg-slate-900/75 p-5 shadow-2xl shadow-black/20 backdrop-blur-xl sm:p-6" aria-live="polite">
            <div class="flex items-center justify-between gap-3">
                <div class="space-y-1">
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Hasil</p>
                    <h3 class="text-2xl font-semibold text-white">Ringkasan profit</h3>
                </div>

                <span v-if="statusInfo" class="rounded-full border px-3 py-1 text-xs font-semibold" :class="statusVariant.badge">
                    {{ statusInfo.label }}
                </span>
            </div>

            <template v-if="result">
                <div class="rounded-3xl border p-4 shadow-inner" :class="statusVariant.panel">
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-white/70">Status pekerjaan</p>
                                <p class="mt-2 text-2xl font-semibold text-white">
                                    {{ statusInfo?.label }}
                                </p>
                            </div>
                            <p class="max-w-md text-sm leading-6 text-white/80">
                                {{ statusInfo?.message }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                    <dl class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                            <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Nama pekerjaan</dt>
                            <dd class="mt-2 text-sm font-semibold text-white">
                                {{ form.name?.trim() || 'Belum diisi' }}
                            </dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                            <dt class="text-xs uppercase tracking-[0.25em] text-slate-400">Harga penawaran</dt>
                            <dd class="mt-2 text-sm font-semibold text-white">
                                {{ formatMoney(form.quote_price) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <article
                        v-for="metric in resultMetrics"
                        :key="metric.label"
                        class="rounded-3xl border border-white/10 bg-slate-950/60 p-4"
                        :class="metric.highlight ? 'ring-1 ring-emerald-400/25' : ''"
                    >
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ metric.label }}</p>
                        <p class="mt-2 text-lg font-semibold text-white">
                            {{ metric.value }}
                        </p>
                    </article>
                </div>

                <div class="rounded-3xl border border-emerald-400/20 bg-emerald-400/10 p-4">
                    <p class="text-sm font-semibold text-emerald-100">
                        Simpan pekerjaan ini setelah login atau daftar.
                    </p>
                    <p class="mt-1 text-sm leading-6 text-emerald-50/90">
                        {{ form.name ? `Nama pekerjaan: ${form.name}` : 'Kalkulasi ini belum disimpan ke akun Anda.' }}
                    </p>
                </div>

                <div class="grid gap-3">
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="isSaving"
                        @click="saveGuestCalculation('login')"
                    >
                        {{ isSaving === 'login' ? 'Menyimpan...' : 'Login & Simpan' }}
                    </button>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="isSaving"
                        @click="saveGuestCalculation('register')"
                    >
                        {{ isSaving === 'register' ? 'Menyimpan...' : 'Daftar & Simpan' }}
                    </button>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10"
                        @click="calculateAgain"
                    >
                        Hitung Lagi
                    </button>
                </div>
            </template>

            <template v-else>
                <div
                    class="rounded-3xl border border-dashed border-white/10 bg-slate-950/50 p-5 text-sm leading-6 text-slate-300"
                    :class="isCalculating ? 'opacity-80' : ''"
                >
                    <p class="font-semibold text-white">
                        {{ isCalculating ? 'Sedang menghitung...' : 'Hasil kalkulasi akan muncul di sini.' }}
                    </p>
                    <ul class="mt-3 space-y-2">
                        <li>• Isi harga penawaran, jam kerja, bahan, jarak tempuh, dan biaya lain.</li>
                        <li>• Klik <span class="font-semibold text-white">Hitung Laba</span> untuk melihat hasil dari backend.</li>
                        <li>• Setelah hasil muncul, Anda bisa login atau daftar untuk menyimpan.</li>
                    </ul>
                </div>
            </template>
        </aside>
    </section>
</template>

<script setup>
import axios from 'axios';
import { computed, nextTick, reactive, ref } from 'vue';

const props = defineProps({
    calculateUrl: {
        type: String,
        required: true,
    },
    storeUrl: {
        type: String,
        required: true,
    },
    loginUrl: {
        type: String,
        required: true,
    },
    registerUrl: {
        type: String,
        required: true,
    },
    defaults: {
        type: Object,
        required: true,
    },
    prefill: {
        type: Object,
        default: () => ({}),
    },
});

const inputClass = 'w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20';

const formRef = ref(null);
const resultRef = ref(null);
const result = ref(null);
const statusInfo = ref(null);
const message = ref('');
const messageTone = ref('success');
const isCalculating = ref(false);
const isSaving = ref('');

const createForm = () => ({
    name: props.prefill?.name ?? props.defaults.name ?? '',
    quote_price: props.prefill?.quote_price ?? props.defaults.quote_price ?? 0,
    tax_percent: props.prefill?.tax_percent ?? props.defaults.tax_percent ?? 11,
    estimated_labor_hours: props.prefill?.estimated_labor_hours ?? props.defaults.estimated_labor_hours ?? 0,
    estimated_materials: props.prefill?.estimated_materials ?? props.defaults.estimated_materials ?? 0,
    estimated_distance_km: props.prefill?.estimated_distance_km ?? props.defaults.estimated_distance_km ?? 0,
    vehicle_cost_per_km: props.prefill?.vehicle_cost_per_km ?? props.defaults.vehicle_cost_per_km ?? 0,
    target_hourly_rate: props.prefill?.target_hourly_rate ?? props.defaults.target_hourly_rate ?? 0,
    overhead_amount: props.prefill?.overhead_amount ?? props.defaults.overhead_amount ?? 0,
    assistant_required: props.prefill?.assistant_required ?? props.defaults.assistant_required ?? false,
    assistant_method: props.prefill?.assistant_method ?? props.defaults.assistant_method ?? 'daily',
    assistant_rate: props.prefill?.assistant_rate ?? props.defaults.assistant_rate ?? 0,
    assistant_estimated_days: props.prefill?.assistant_estimated_days ?? props.defaults.assistant_estimated_days ?? 0,
    assistant_estimated_hours: props.prefill?.assistant_estimated_hours ?? props.defaults.assistant_estimated_hours ?? 0,
});

const form = reactive(createForm());
const quotePriceDisplay = ref(formatNumberInput(form.quote_price));

const statusVariantMap = {
    Rugi: {
        badge: 'border-rose-400/20 bg-rose-400/15 text-rose-100',
        panel: 'border-rose-400/20 bg-gradient-to-br from-rose-500/15 to-slate-950/40',
    },
    'Di bawah target': {
        badge: 'border-amber-400/20 bg-amber-400/15 text-amber-100',
        panel: 'border-amber-400/20 bg-gradient-to-br from-amber-500/15 to-slate-950/40',
    },
    'Sesuai target': {
        badge: 'border-emerald-400/20 bg-emerald-400/15 text-emerald-100',
        panel: 'border-emerald-400/20 bg-gradient-to-br from-emerald-500/15 to-slate-950/40',
    },
    default: {
        badge: 'border-slate-400/20 bg-slate-400/15 text-slate-100',
        panel: 'border-white/10 bg-slate-950/60',
    },
};

const statusVariant = computed(() => statusVariantMap[statusInfo.value?.label] ?? statusVariantMap.default);

const resultMetrics = computed(() => {
    if (!result.value) {
        return [];
    }

    return [
        {
            label: 'Estimasi total biaya',
            value: formatMoney(result.value.estimated_total_cost),
        },
        {
            label: 'Estimasi laba',
            value: formatMoney(result.value.estimated_profit),
        },
        {
            label: 'Estimasi margin %',
            value: formatPercent(result.value.estimated_margin_percent),
        },
        {
            label: 'Estimasi penghasilan per jam',
            value: formatMoney(result.value.estimated_hourly_return),
        },
        {
            label: 'Pajak',
            value: formatMoney(result.value.tax_amount),
        },
        {
            label: 'Total tagihan termasuk pajak',
            value: formatMoney(result.value.total_invoice_amount),
            highlight: true,
        },
    ];
});

const alertClass = computed(() => {
    return messageTone.value === 'error'
        ? 'border-rose-400/20 bg-rose-400/10 text-rose-100'
        : 'border-emerald-400/20 bg-emerald-400/10 text-emerald-100';
});

function toNumber(value) {
    if (value === '' || value === null || value === undefined) {
        return null;
    }

    return Number(value);
}

function formatNumberInput(value) {
    const numericValue = Number(value ?? 0);

    if (!Number.isFinite(numericValue) || numericValue === 0) {
        return '';
    }

    return new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    }).format(numericValue);
}

function handleQuotePriceInput(event) {
    const digitsOnly = String(event.target.value ?? '').replace(/[^\d]/g, '');

    quotePriceDisplay.value = digitsOnly === ''
        ? ''
        : new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0,
        }).format(Number(digitsOnly));

    form.quote_price = digitsOnly === '' ? 0 : Number(digitsOnly);
}

function normalizePayload(destination = null) {
    const assistantMethod = form.assistant_required ? form.assistant_method : null;

    return {
        name: form.name ? form.name : null,
        quote_price: toNumber(form.quote_price),
        tax_percent: toNumber(form.tax_percent),
        estimated_labor_hours: toNumber(form.estimated_labor_hours),
        estimated_materials: toNumber(form.estimated_materials),
        estimated_distance_km: toNumber(form.estimated_distance_km),
        vehicle_cost_per_km: toNumber(form.vehicle_cost_per_km),
        target_hourly_rate: toNumber(form.target_hourly_rate),
        overhead_amount: toNumber(form.overhead_amount),
        assistant_required: Boolean(form.assistant_required),
        assistant_method: assistantMethod,
        assistant_rate: form.assistant_required ? toNumber(form.assistant_rate) : null,
        assistant_estimated_days: form.assistant_required && assistantMethod === 'daily' ? toNumber(form.assistant_estimated_days) : null,
        assistant_estimated_hours: form.assistant_required && assistantMethod === 'hourly' ? toNumber(form.assistant_estimated_hours) : null,
        destination,
    };
}

async function submitCalculation() {
    isCalculating.value = true;
    message.value = 'Menghitung estimasi...';
    messageTone.value = 'success';
    result.value = null;
    statusInfo.value = null;

    try {
        const response = await axios.post(props.calculateUrl, normalizePayload());
        result.value = response.data.result;
        statusInfo.value = response.data.status;
        message.value = response.data.message;
        messageTone.value = 'success';

        await nextTick();
        resultRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (error) {
        message.value = error?.response?.data?.message ?? 'Perhitungan gagal. Silakan periksa input Anda.';
        messageTone.value = 'error';
    } finally {
        isCalculating.value = false;
    }
}

async function saveGuestCalculation(destination) {
    if (!result.value) {
        return;
    }

    isSaving.value = destination;
    message.value = '';

    try {
        const response = await axios.post(props.storeUrl, normalizePayload(destination));
        window.location.href = response.data.redirect_url ?? (destination === 'register' ? props.registerUrl : props.loginUrl);
    } catch (error) {
        message.value = error?.response?.data?.message ?? 'Gagal menyimpan kalkulasi sementara.';
        messageTone.value = 'error';
        isSaving.value = '';
    }
}

async function resetForm() {
    Object.assign(form, createForm());
    quotePriceDisplay.value = formatNumberInput(form.quote_price);
    result.value = null;
    statusInfo.value = null;
    message.value = '';
    messageTone.value = 'success';
    await nextTick();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

async function calculateAgain() {
    result.value = null;
    statusInfo.value = null;
    message.value = '';
    messageTone.value = 'success';
    await nextTick();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function formatMoney(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(Number(value ?? 0));
}

function formatPercent(value) {
    return `${Number(value ?? 0).toFixed(2)}%`;
}
</script>
