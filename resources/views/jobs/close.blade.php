@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Tutup Pekerjaan</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Masukkan hasil aktual lalu tutup pekerjaan</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Satu kali simpan akan mengubah status job menjadi selesai dan menyimpan perbandingan estimasi vs aktual.
            </p>
        </section>

        @include('jobs.partials.actual-form', [
            'action' => route('jobs.close', $job),
            'method' => 'POST',
            'submitLabel' => 'Tutup Pekerjaan',
            'job' => $job,
            'eyebrow' => 'Tutup Pekerjaan',
            'heading' => 'Simpan hasil aktual pekerjaan',
            'description' => 'Isi hasil aktual lengkap lalu simpan. Status job akan berubah menjadi completed setelah berhasil.',
        ])
    </div>
@endsection
