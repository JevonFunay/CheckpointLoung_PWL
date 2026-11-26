@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
    <section class="panel mx-auto max-w-md p-6 sm:p-8">
        <h1 class="judul-halaman">Masuk</h1>
        <p class="mt-2 text-slate-600">Masuk untuk mengonfirmasi dan mengelola reservasi.</p>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <x-kolom name="email" label="Email" type="email" autocomplete="username" required autofocus />
            <x-kolom name="password" label="Kata sandi" type="password" autocomplete="current-password" required />
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                <input class="rounded border-slate-400 text-indigo-700 focus:ring-indigo-700" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
            <button type="submit" class="tombol tombol-utama w-full">Masuk</button>
        </form>
        <p class="mt-5 text-sm text-slate-600">Belum punya akun? <a class="tautan" href="{{ route('register') }}">Daftar</a></p>
    </section>
@endsection
