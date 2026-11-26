<dd class="mt-1 grid w-full max-w-60 grid-cols-[2.75rem_minmax(0,1fr)_2.75rem] items-center gap-2">
    @if ($durasiMenit > 60)
        <a class="tombol tombol-putih size-11 p-0 text-lg leading-none"
           href="{{ route('reservasi.konfirmasi', [$ruangan, ...$jadwal, 'durasi' => ($durasiMenit - 30) / 60]) }}"
           aria-label="Kurangi durasi 30 menit">−</a>
    @else
        <button type="button" class="tombol tombol-putih size-11 cursor-not-allowed p-0 text-lg leading-none opacity-50" aria-label="Kurangi durasi 30 menit" disabled>−</button>
    @endif
    <span class="min-w-0 text-center font-semibold leading-tight tabular-nums">{{ \App\Support\JadwalRuangan::teksDurasi($durasiMenit) }}</span>
    @if ($durasiMenit < \App\Support\JadwalRuangan::DURASI_MAKSIMAL * 60)
        <a class="tombol tombol-putih size-11 p-0 text-lg leading-none"
           href="{{ route('reservasi.konfirmasi', [$ruangan, ...$jadwal, 'durasi' => ($durasiMenit + 30) / 60]) }}"
           aria-label="Tambah durasi 30 menit">+</a>
    @else
        <button type="button" class="tombol tombol-putih size-11 cursor-not-allowed p-0 text-lg leading-none opacity-50" aria-label="Tambah durasi 30 menit" disabled>+</button>
    @endif
</dd>
