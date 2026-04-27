@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1.1fr)_320px] lg:items-end">
                <div class="space-y-4">
                    <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Kalkulator Publik</p>
                    <h1 class="max-w-2xl text-3xl font-semibold leading-tight text-white md:text-4xl">
                        Hitung profit pekerjaan tanpa login, lalu simpan bila hasilnya cocok.
                    </h1>
                    <p class="max-w-2xl text-sm leading-6 text-slate-300 md:text-base">
                        Backend Laravel menjadi sumber kebenaran. Vue hanya mengirim input, menampilkan hasil, dan membantu alur login/daftar untuk menyimpan kalkulasi.
                    </p>

                    <div class="flex flex-wrap gap-2">
                        <span class="rounded-full border border-white/10 bg-slate-900/60 px-3 py-1 text-xs font-medium text-slate-200">
                            IDR tanpa desimal
                        </span>
                        <span class="rounded-full border border-white/10 bg-slate-900/60 px-3 py-1 text-xs font-medium text-slate-200">
                            Jarak tempuh dalam KM
                        </span>
                        <span class="rounded-full border border-white/10 bg-slate-900/60 px-3 py-1 text-xs font-medium text-slate-200">
                            Mobile-first
                        </span>
                    </div>
                </div>

                <div class="grid gap-3 rounded-3xl border border-white/10 bg-slate-900/60 p-4 text-sm text-slate-200 md:p-5">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-emerald-400/15 text-emerald-200">1</span>
                        <p>Guest bisa menghitung tanpa login.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-emerald-400/15 text-emerald-200">2</span>
                        <p>Hasil tampil sebelum disimpan.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-emerald-400/15 text-emerald-200">3</span>
                        <p>Login & Simpan atau Daftar & Simpan tersedia setelah hasil muncul.</p>
                    </div>
                </div>
            </div>
        </section>

        <div
            id="public-calculator"
            data-calculate-url="{{ route('calculator.calculate') }}"
            data-store-url="{{ route('calculator.store-guest-payload') }}"
            data-login-url="{{ route('login') }}"
            data-register-url="{{ route('register') }}"
            data-defaults='@json($defaults)'
            data-prefill='@json($prefill)'
        ></div>
    </div>
@endsection
