<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · Rental PlayStation</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col">
    <header class="border-b border-slate-200 bg-white">
        <nav class="wadah flex flex-wrap items-center justify-between gap-x-4 gap-y-2 py-3" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="shrink-0 text-xl font-extrabold tracking-tight">
                Rental<span class="text-indigo-700">PS</span>
            </a>
            <div class="order-last flex w-full flex-wrap items-center gap-1 border-t border-slate-100 pt-2 sm:order-none sm:w-auto sm:border-0 sm:pt-0">
                <a href="{{ route('katalog') }}" class="tautan-nav" @if (request()->routeIs('katalog*')) aria-current="page" @endif>Katalog</a>
                @auth
                    @if (auth()->user()->role === 'pelanggan')
                        <a href="{{ route('reservasi.index') }}" class="tautan-nav" @if (request()->routeIs('reservasi.*')) aria-current="page" @endif>Reservasi Saya</a>
                    @else
                        <a href="{{ route('admin.tipe-ruangan.index') }}" class="tautan-nav" @if (request()->routeIs('admin.tipe-ruangan.*')) aria-current="page" @endif>Tipe Ruangan</a>
                        <a href="{{ route('admin.ruangan.index') }}" class="tautan-nav" @if (request()->routeIs('admin.ruangan.*')) aria-current="page" @endif>Ruangan Fisik</a>
                        <a href="{{ route('admin.reservasi.index') }}" class="tautan-nav" @if (request()->routeIs('admin.reservasi.*')) aria-current="page" @endif>Semua Reservasi</a>
                    @endif
                @endauth
            </div>
            <div class="ml-auto flex items-center gap-2 sm:ml-0">
                @auth
                    <span class="hidden max-w-32 truncate text-sm font-medium text-slate-600 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="tombol tombol-putih" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="tautan-nav" href="{{ route('login') }}">Masuk</a>
                    <a class="tombol tombol-utama" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="wadah flex-1 py-6 sm:py-9">
        @include('layouts.pesan')
        @yield('content')
    </main>

    <footer class="mt-8 border-t border-slate-200 bg-white">
        <div class="wadah flex flex-wrap items-center justify-between gap-2 py-5 text-sm text-slate-600">
            <span>Rental PlayStation</span>
            <span>Jadwal dalam WIB (Asia/Jakarta)</span>
        </div>
    </footer>
</body>
</html>
