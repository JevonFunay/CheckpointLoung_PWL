<dl class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
    <div>
        <dt class="text-sm text-slate-600">Ruangan</dt>
        <dd class="mt-1 font-semibold">{{ $ruangan->kode }} · {{ $ruangan->tipeRuangan->nama }}</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Tanggal mulai</dt>
        <dd class="mt-1 font-semibold">{{ $mulai->format('d/m/Y') }}</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Jam mulai–selesai</dt>
        <dd class="mt-1 font-semibold">{{ $mulai->format('H:i') }}–{{ $selesai->format($mulai->isSameDay($selesai) ? 'H:i' : 'd/m/Y, H:i') }} WIB</dd>
    </div>
    <div>
        <dt class="text-sm text-slate-600">Durasi</dt>
        <dd class="mt-1 font-semibold">{{ $durasi }} jam</dd>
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
