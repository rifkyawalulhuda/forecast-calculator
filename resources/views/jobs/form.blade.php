@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Pekerjaan Baru</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Buat pekerjaan baru</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Data estimasi akan dihitung oleh backend menggunakan pengaturan user. Tarif asisten dan overhead default mengikuti menu Pengaturan.
            </p>
        </section>

        @include('jobs.partials.estimate-form', [
            'action' => route('jobs.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Pekerjaan',
            'job' => $job ?? null,
            'settings' => $settings,
            'eyebrow' => 'Estimasi Pekerjaan',
            'heading' => 'Isi estimasi untuk pekerjaan baru',
            'description' => 'Setelah disimpan, Anda bisa membuka detail pekerjaan, menutupnya, atau mengedit lagi jika perlu.',
        ])
    </div>
@endsection
