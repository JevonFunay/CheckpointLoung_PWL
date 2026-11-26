<dl class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
    <div>
        <dt class="text-sm text-slate-600">Ruangan</dt>
        <dd class="mt-1 font-semibold">{{ $ruangan->namaTampilan($admin ?? false) }}</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Tanggal mulai</dt>
        <dd class="mt-1 font-semibold">{{ $mulai->format('d/m/Y') }}</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Jam mulai–selesai</dt>
        <dd class="mt-1 font-semibold">{{ $mulai->format('H:i') }} - {{ $selesai->format('H:i') }} WIB</dd>
        @unless ($mulai->isSameDay($selesai))
            <dd class="text-sm text-slate-600">Selesai {{ $selesai->format('d/m/Y') }}</dd>
        @endunless
    </div>
    <div>
        <dt class="text-sm text-slate-600">Durasi</dt>
        @if ($ubahDurasi ?? false)
            @include('reservasi.atur-durasi')
        @else
            <dd class="mt-1 font-semibold">{{ \App\Support\JadwalRuangan::teksDurasi($durasiMenit) }}</dd>
        @endif
    </div>
    <div>
        <dt class="text-sm text-slate-600">Tarif per jam</dt>
        <dd class="mt-1 font-semibold">Rp{{ number_format($harga, 0, ',', '.') }}</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Total harga</dt>
        <dd class="mt-1 text-xl font-bold text-indigo-800">Rp{{ number_format($total, 0, ',', '.') }}</dd>
    </div>
</dl>
