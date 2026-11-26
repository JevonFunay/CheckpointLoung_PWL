@extends('layouts.app')
@section('title', $admin ? 'Semua Reservasi' : 'Reservasi Saya')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="judul-halaman">{{ $admin ? 'Semua Reservasi' : 'Reservasi Saya' }}</h1>
        @unless ($admin)
            <a class="tombol tombol-utama" href="{{ route('katalog') }}#cek-jadwal">Buat reservasi</a>
        @endunless
    </div>

    @if ($daftar->isEmpty())
        <p class="panel mt-6 p-6 text-slate-700">Belum ada reservasi.</p>
    @else
        <ul class="panel mt-6 divide-y divide-slate-100">
            @foreach ($daftar as $reservasi)
                <li class="grid items-center gap-3 p-5 sm:grid-cols-2 sm:gap-4 lg:grid-cols-[1.15fr_1.3fr_0.8fr_auto]">
                    <div>
                        <p class="font-bold">{{ $reservasi->ruangan->namaTampilan($admin) }}</p>
                        @if ($admin)
                            <p class="mt-0.5 break-words text-sm text-slate-600">{{ $reservasi->pelanggan->name }}</p>
                        @endif
                    </div>
                    <p class="text-sm text-slate-700">
                        <span class="block">{{ $reservasi->mulai->format('d/m/Y') }}</span>
                        {{ $reservasi->mulai->format('H:i') }} - {{ $reservasi->selesai->format('H:i') }} WIB
                        @unless ($reservasi->mulai->isSameDay($reservasi->selesai))
                            <span class="block">Selesai {{ $reservasi->selesai->format('d/m/Y') }}</span>
                        @endunless
                    </p>
                    <p class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                        Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}
                        <x-status-reservasi :status="$reservasi->status" />
                    </p>
                    <a class="tombol tombol-putih justify-self-start lg:justify-self-end" href="{{ route($admin ? 'admin.reservasi.show' : 'reservasi.show', $reservasi) }}" aria-label="Lihat detail reservasi #{{ $reservasi->id }}">Lihat detail</a>
                </li>
            @endforeach
        </ul>
    @endif
    <div class="mt-5">{{ $daftar->links() }}</div>
@endsection
