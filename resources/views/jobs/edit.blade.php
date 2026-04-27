@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Edit Estimasi</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Perbarui estimasi pekerjaan</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Ubah estimasi hanya di sini. Saat disimpan, backend akan menghitung ulang total biaya, laba, dan margin.
            </p>
        </section>

        @include('jobs.partials.estimate-form', [
            'action' => route('jobs.update', $job),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
            'job' => $job,
            'settings' => $settings,
            'eyebrow' => 'Edit Estimasi',
            'heading' => 'Perbarui estimasi pekerjaan',
            'description' => 'Gunakan halaman ini jika Anda ingin memperbaiki harga penawaran, jam kerja, bahan, jarak tempuh, overhead, atau asisten.',
        ])
    </div>
@endsection
