@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <section class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Daftar</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Buat akun baru</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Setelah daftar, Anda bisa masuk ke dashboard dan melihat shell aplikasi dasar.
            </p>

            @if ($guestSave)
                <div class="mt-5 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
                    Setelah daftar, kalkulasi akan disimpan otomatis.
                </div>
            @endif

            <form method="POST" action="{{ route('register.store', request()->query()) }}" class="mt-6 space-y-4">
                @csrf

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-200">Nama</span>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                        placeholder="Nama Anda"
                    >
                </label>

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-200">Email</span>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                        placeholder="nama@email.com"
                    >
                </label>

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-200">Kata sandi</span>
                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                        placeholder="Minimal 8 karakter"
                    >
                </label>

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-200">Konfirmasi kata sandi</span>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-sm text-white outline-none focus:border-emerald-400"
                        placeholder="Ulangi kata sandi"
                    >
                </label>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300">
                    Daftar
                </button>
            </form>

            <div class="mt-6 flex flex-col gap-2 text-sm text-slate-300">
                <p>Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-200 hover:text-emerald-100">Masuk</a></p>
                <p>Kembali ke <a href="{{ route('calculator.index') }}" class="font-semibold text-emerald-200 hover:text-emerald-100">kalkulator</a>.</p>
            </div>
        </section>
    </div>
@endsection
