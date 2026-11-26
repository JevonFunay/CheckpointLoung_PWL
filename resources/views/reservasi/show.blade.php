@extends('layouts.app')
@section('title', 'Detail Reservasi')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="judul-halaman">Reservasi #{{ $reservasi->id }}</h1>
            <x-status-reservasi :status="$reservasi->status" />
        </div>
        <section class="panel mt-6 p-6 sm:p-8" aria-label="Detail reservasi">
            @if ($admin)
                <dl class="mb-5 border-b border-slate-200 pb-5">
                    <dt class="text-sm text-slate-600">Pelanggan</dt>
                    <dd class="mt-1 break-words font-semibold">{{ $reservasi->pelanggan->name }} <span class="font-normal text-slate-600">· {{ $reservasi->pelanggan->email }}</span></dd>
                </dl>
            @endif
            @include('reservasi.ringkasan', [
                'ruangan' => $reservasi->ruangan,
                'mulai' => $reservasi->mulai,
                'selesai' => $reservasi->selesai,
                'durasiMenit' => (int) $reservasi->mulai->diffInMinutes($reservasi->selesai),
                'harga' => $reservasi->harga_per_jam,
                'total' => $reservasi->total_harga,
            ])
            <div class="mt-7 flex flex-wrap items-start gap-3 border-t border-slate-200 pt-6">
                <a class="tombol tombol-putih" href="{{ route($admin ? 'admin.reservasi.index' : 'reservasi.index') }}">Kembali ke daftar</a>
                @if (! $admin && $reservasi->bisaDibatalkan())
                    <form method="POST" action="{{ route('reservasi.batalkan', $reservasi) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                        @csrf
                        @method('PATCH')
                        <button class="tombol tombol-bahaya" type="submit">Batalkan reservasi</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection
