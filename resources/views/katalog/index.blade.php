@extends('layouts.app')
@section('title', ($beranda ?? false) ? 'Beranda' : 'Katalog Ruangan')

@section('content')
    @if ($beranda ?? false)
        <section class="hero-lounge flex min-h-[27rem] items-end rounded-2xl px-6 pb-8 pt-36 text-white sm:items-center sm:px-12 sm:py-12 lg:px-16">
            <div class="max-w-xl">
                <h1 class="text-[2.65rem] font-extrabold leading-[1.02] tracking-tight sm:text-6xl">
                    Reservasi Ruangan<br class="hidden sm:block"> Rental PlayStation
                </h1>
                <p class="mt-5 max-w-md text-base text-slate-200 sm:text-lg">
                    Pilih ruangan dan jadwal bermain. Datang dan main PlayStation bersama teman di tempat.
                </p>
                <a href="#cek-jadwal" class="tombol mt-7 border-white bg-white text-indigo-950 hover:bg-indigo-100">Cek jadwal</a>
            </div>
        </section>
    @else
        <h1 class="judul-halaman">Katalog Ruangan</h1>
    @endif

    <section class="mt-8 sm:mt-10" aria-labelledby="judul-tipe">
        <h2 id="judul-tipe" class="judul-bagian">Tipe ruangan dengan fasilitasnya</h2>
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($tipeRuangan as $tipe)
                <article class="panel flex flex-col p-5 sm:p-6">
                    <h3 class="text-xl font-bold tracking-tight">{{ $tipe->nama }}</h3>
                    <p class="mt-2">
                        <span class="text-2xl font-bold tracking-tight text-indigo-800">Rp{{ number_format($tipe->harga_per_jam, 0, ',', '.') }}</span>
                        <span class="text-sm text-slate-600">/ jam</span>
                    </p>
                    <dl class="mt-4 space-y-2 border-t border-slate-200 pt-4 text-sm">
                        <div class="grid grid-cols-[5rem_1fr] gap-2"><dt class="text-slate-600">Kapasitas</dt><dd class="font-semibold">{{ $tipe->kapasitas }}</dd></div>
                        <div class="grid grid-cols-[5rem_1fr] gap-2"><dt class="text-slate-600">Konsol</dt><dd class="font-semibold">{{ $tipe->konsol }}</dd></div>
                        <div class="grid grid-cols-[5rem_1fr] gap-2"><dt class="text-slate-600">TV</dt><dd class="font-semibold">{{ $tipe->tv }}</dd></div>
                    </dl>
                    <p class="mb-4 mt-4 leading-relaxed text-slate-600">{{ $tipe->fasilitas }}</p>
                    <p class="mt-auto text-sm font-medium text-slate-600">{{ $tipe->ruangan_aktif_count }} ruangan aktif</p>
                </article>
            @empty
                <p class="text-slate-600">Katalog belum berisi tipe ruangan.</p>
            @endforelse
        </div>
    </section>

    @include('katalog.jadwal')
@endsection
