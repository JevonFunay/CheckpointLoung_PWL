@extends('layouts.app')
@section('title', $tipe->exists ? 'Ubah Tipe Ruangan' : 'Tambah Tipe Ruangan')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="judul-halaman">{{ $tipe->exists ? 'Ubah Tipe Ruangan' : 'Tambah Tipe Ruangan' }}</h1>
        <form method="POST" action="{{ $tipe->exists ? route('admin.tipe-ruangan.update', $tipe) : route('admin.tipe-ruangan.store') }}" class="panel mt-6 grid gap-4 p-6 sm:grid-cols-2 sm:p-8">
            @csrf
            @if ($tipe->exists)
                @method('PATCH')
            @endif
            <x-kolom name="nama" label="Nama tipe" :value="$tipe->nama" maxlength="100" required />
            <x-kolom name="kapasitas" label="Kapasitas" :value="$tipe->kapasitas" placeholder="Contoh 3–4 orang" maxlength="40" required />
            <x-kolom name="konsol" label="Konsol" :value="$tipe->konsol" maxlength="120" required />
            <x-kolom name="tv" label="Televisi" :value="$tipe->tv" maxlength="80" required />
            <x-kolom name="harga_per_jam" label="Tarif per jam (rupiah)" type="number" :value="$tipe->harga_per_jam" min="1" max="2147483647" step="1" required />
            <div class="sm:col-span-2">
                <label for="fasilitas" class="label">Fasilitas</label>
                @php($fasilitas = old('fasilitas', $tipe->fasilitas))
                <textarea class="isian" id="fasilitas" name="fasilitas" rows="3" maxlength="1000" @error('fasilitas') aria-invalid="true" @enderror required>{{ is_string($fasilitas) ? $fasilitas : '' }}</textarea>
            </div>
            <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-4 sm:col-span-2">
                <button type="submit" class="tombol tombol-utama">Simpan tipe ruangan</button>
                <a href="{{ route('admin.tipe-ruangan.index') }}" class="tombol tombol-putih">Kembali</a>
            </div>
        </form>
    </div>
@endsection
