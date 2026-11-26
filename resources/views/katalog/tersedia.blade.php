@extends('layouts.app')
@section('title', 'Ruangan Tersedia')

@section('content')
    @php($admin = auth()->user()?->role === 'admin')
    <section class="mt-9" aria-labelledby="judul-tersedia">
        <h2 id="judul-tersedia" class="judul-bagian">Ruangan tersedia</h2>
        <p class="mt-1 text-slate-600">
            {{ $mulai->format('d/m/Y') }} · {{ $mulai->format('H:i') }} - {{ $selesai->format('H:i') }} WIB
            · {{ \App\Support\JadwalRuangan::teksDurasi($durasiMenit) }}
        </p>
        @if ($ruanganTersedia->isEmpty())
            <p class="panel mt-4 p-5 text-slate-700">Semua ruangan penuh atau nonaktif untuk jadwal ini. Coba ubah tanggal atau jam mulai.</p>
        @else
            <ul class="panel mt-4 divide-y divide-slate-100" aria-label="Pilihan ruangan tersedia">
                @foreach ($ruanganTersedia as $ruangan)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">
                        <div>
                            <p class="font-bold">{{ $ruangan->namaTampilan($admin) }}</p>
                            <p class="mt-0.5 text-sm text-slate-600">{{ $ruangan->tipeRuangan->kapasitas }} · Rp{{ number_format($ruangan->tipeRuangan->harga_per_jam, 0, ',', '.') }} / jam</p>
                        </div>
                        @unless ($admin)
                            <a class="tombol tombol-putih" aria-label="Pilih ruangan {{ $ruangan->namaTampilan() }}" href="{{ route('reservasi.konfirmasi', [$ruangan, ...$jadwal]) }}">Pilih ruangan</a>
                        @endunless
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
    <a class="tombol tombol-putih mt-5" href="{{ route('katalog', ['tanggal' => $hariOperasional->toDateString()]) }}#cek-jadwal">Buka jadwal ruangan</a>
@endsection
