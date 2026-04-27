@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/10 backdrop-blur md:p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-200/70">Edit Aktual</p>
            <h1 class="mt-2 text-2xl font-semibold text-white">Perbarui data aktual job</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">
                Job tetap selesai. Anda hanya memperbarui data aktual agar perbandingan hasil tetap akurat.
            </p>
        </section>

        @include('jobs.partials.actual-form', [
            'action' => route('jobs.actuals.update', $job),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
            'job' => $job,
            'eyebrow' => 'Edit Aktual',
            'heading' => 'Perbarui hasil aktual pekerjaan',
            'description' => 'Perubahan aktual akan dihitung ulang oleh backend tanpa mengubah estimasi yang sudah tersimpan.',
        ])
    </div>
@endsection
