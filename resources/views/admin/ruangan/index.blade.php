@extends('layouts.app')
@section('title', 'Ruangan Fisik')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="judul-halaman">Ruangan Fisik</h1>
        <a class="tombol tombol-utama" href="{{ route('admin.ruangan.create') }}">Tambah ruangan</a>
    </div>
    <div class="panel mt-6 overflow-x-auto">
        <table class="tabel">
            <thead>
                <tr>
                    <th scope="col">Tipe ruangan</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="whitespace-nowrap">Jumlah reservasi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $ruangan)
                    <tr>
                        <th scope="row" class="text-base font-semibold">{{ $ruangan->tipeRuangan->nama }}</th>
                        <td class="whitespace-nowrap">{{ $ruangan->kode }}</td>
                        <td><span @class(['lencana', 'lencana-aktif' => $ruangan->aktif, 'lencana-nonaktif' => ! $ruangan->aktif])>{{ $ruangan->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>{{ $ruangan->reservasi_count }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a class="tombol tombol-putih" href="{{ route('admin.ruangan.edit', $ruangan) }}" aria-label="Ubah ruangan {{ $ruangan->kode }}">Ubah</a>
                                @if ($ruangan->reservasi_count === 0)
                                    <form method="POST" action="{{ route('admin.ruangan.destroy', $ruangan) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="tombol tombol-bahaya" type="submit" aria-label="Hapus ruangan {{ $ruangan->kode }}">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada ruangan fisik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $daftar->links() }}</div>
@endsection
