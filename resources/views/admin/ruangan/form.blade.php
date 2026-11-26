@extends('layouts.app')
@section('title', $ruangan->exists ? 'Ubah Ruangan' : 'Tambah Ruangan')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="judul-halaman">{{ $ruangan->exists ? 'Ubah Ruangan' : 'Tambah Ruangan' }}</h1>
        @if ($daftarTipe->isEmpty())
            <p class="mt-3 text-slate-700">Buat <a class="tautan" href="{{ route('admin.tipe-ruangan.create') }}">tipe ruangan</a> untuk menambahkan ruangan fisik.</p>
        @else
            <form method="POST" action="{{ $ruangan->exists ? route('admin.ruangan.update', $ruangan) : route('admin.ruangan.store') }}" class="panel mt-6 space-y-4 p-6 sm:p-8">
                @csrf
                @if ($ruangan->exists)
                    @method('PATCH')
                @endif

                @if ($punyaRiwayat)
                    <p class="text-sm text-slate-600">Kode dan tipe tetap mengikuti riwayat reservasi. Pilih Nonaktif untuk menutup pemesanan baru.</p>
                @endif
                <div>
                    <label for="tipe_ruangan_id" class="label">Tipe ruangan</label>
                    @php($tipeTerpilih = $punyaRiwayat ? $ruangan->tipe_ruangan_id : old('tipe_ruangan_id', $ruangan->tipe_ruangan_id))
                    @if ($punyaRiwayat)
                        <input type="hidden" name="tipe_ruangan_id" value="{{ $ruangan->tipe_ruangan_id }}">
                    @endif
                    <select id="tipe_ruangan_id" name="tipe_ruangan_id" class="isian" @error('tipe_ruangan_id') aria-invalid="true" @enderror @disabled($punyaRiwayat) required>
                        <option value="">Pilih tipe ruangan</option>
                        @foreach ($daftarTipe as $tipe)
                            <option value="{{ $tipe->id }}" @selected(is_numeric($tipeTerpilih) && (int) $tipeTerpilih === $tipe->id)>{{ $tipe->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <x-kolom name="kode" label="Kode ruangan" :value="$ruangan->kode" placeholder="Contoh SQ-03" maxlength="20" :readonly="$punyaRiwayat" required />
                <div>
                    <label for="aktif" class="label">Status ruangan</label>
                    <select id="aktif" name="aktif" class="isian" required>
                        <option value="1" @selected((bool) old('aktif', $ruangan->aktif))>Aktif</option>
                        <option value="0" @selected(! (bool) old('aktif', $ruangan->aktif))>Nonaktif</option>
                    </select>
                </div>
                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-4">
                    <button class="tombol tombol-utama" type="submit">Simpan ruangan</button>
                    <a class="tombol tombol-putih" href="{{ route('admin.ruangan.index') }}">Kembali</a>
                </div>
            </form>
        @endif
    </div>
@endsection
