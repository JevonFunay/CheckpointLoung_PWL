@extends('layouts.app')
@section('title', 'Konfirmasi Reservasi')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="judul-halaman">Konfirmasi Reservasi</h1>
        <p class="mt-2 text-slate-600">Periksa ruangan, jadwal, dan total sebelum memesan.</p>
        <section class="panel mt-6 p-6 sm:p-8" aria-label="Ringkasan reservasi">
            @include('reservasi.ringkasan', ['ubahDurasi' => true])
            @if ($peringatan !== null)
                <p role="alert" class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">{{ $peringatan }}</p>
            @endif
            <form method="POST" action="{{ route('reservasi.store', $ruangan) }}" class="mt-7 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-6">
                @csrf
                @foreach ($jadwal as $kolom => $nilai)
                    <input type="hidden" name="{{ $kolom }}" value="{{ $nilai }}">
                @endforeach
                <input type="hidden" name="harga_tampil" value="{{ $harga }}">
                <button type="submit" class="tombol tombol-utama disabled:cursor-not-allowed disabled:opacity-50" @disabled($peringatan !== null)>Konfirmasi reservasi</button>
                <a class="tombol tombol-putih" href="{{ $tautanKatalog }}#cek-jadwal">Pilih slot lain</a>
            </form>
        </section>
    </div>
@endsection
