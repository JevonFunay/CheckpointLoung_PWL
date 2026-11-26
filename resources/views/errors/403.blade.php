@extends('layouts.app')
@section('title', 'Akses ditolak')

@section('content')
    <section class="panel mx-auto max-w-lg p-6 sm:p-8">
        <h1 class="judul-halaman">Akses ditolak</h1>
        <p class="mt-3 text-slate-600">Akun Anda tidak memiliki akses ke halaman ini.</p>
        <a class="tombol tombol-utama mt-5" href="{{ route('katalog') }}">Buka katalog</a>
    </section>
@endsection
