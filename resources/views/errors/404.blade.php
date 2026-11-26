@extends('layouts.app')
@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="panel mx-auto max-w-lg p-6 sm:p-8">
        <h1 class="judul-halaman">Halaman tidak ditemukan</h1>
        <p class="mt-3 text-slate-600">Periksa alamat atau kembali ke katalog.</p>
        <a class="tombol tombol-utama mt-5" href="{{ route('katalog') }}">Buka katalog</a>
    </section>
@endsection
