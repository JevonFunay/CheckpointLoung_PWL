@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
    <section class="panel mx-auto max-w-md p-6 sm:p-8">
        <h1 class="judul-halaman">Daftar</h1>
        <p class="mt-2 text-slate-600">Buat akun untuk memesan ruangan.</p>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <x-kolom name="name" label="Nama" autocomplete="name" maxlength="255" required autofocus />
            <x-kolom name="email" label="Email" type="email" autocomplete="username" maxlength="255" required />
            <x-kolom name="password" label="Kata sandi (minimal 8 karakter)" type="password" autocomplete="new-password" minlength="8" required />
            <x-kolom name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" minlength="8" required />
            <button type="submit" class="tombol tombol-utama w-full">Buat akun</button>
        </form>
        <p class="mt-5 text-sm text-slate-600">Sudah punya akun? <a class="tautan" href="{{ route('login') }}">Masuk</a></p>
    </section>
@endsection
