@extends('layouts.app')
@section('title', 'Tipe Ruangan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="judul-halaman">Tipe Ruangan</h1>
        <a class="tombol tombol-utama" href="{{ route('admin.tipe-ruangan.create') }}">Tambah tipe ruangan</a>
    </div>
    <div class="panel mt-6 overflow-x-auto">
        <table class="tabel">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Kapasitas</th>
                    <th scope="col" class="whitespace-nowrap">Tarif per jam</th>
                    <th scope="col" class="whitespace-nowrap">Jumlah ruangan</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $tipe)
                    <tr>
                        <th scope="row" class="text-base font-semibold">{{ $tipe->nama }}</th>
                        <td class="whitespace-nowrap">{{ $tipe->kapasitas }}</td>
                        <td>Rp{{ number_format($tipe->harga_per_jam, 0, ',', '.') }}</td>
                        <td>{{ $tipe->ruangan_count }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a class="tombol tombol-putih" href="{{ route('admin.tipe-ruangan.edit', $tipe) }}" aria-label="Ubah {{ $tipe->nama }}">Ubah</a>
                                @if ($tipe->ruangan_count === 0)
                                    <form method="POST" action="{{ route('admin.tipe-ruangan.destroy', $tipe) }}" onsubmit="return confirm('Hapus tipe ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="tombol tombol-bahaya" type="submit" aria-label="Hapus {{ $tipe->nama }}">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada tipe ruangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $daftar->links() }}</div>
@endsection
