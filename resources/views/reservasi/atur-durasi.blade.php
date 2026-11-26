<dd class="mt-1 flex flex-wrap items-center gap-3">
    @if ($durasiMenit > 60)
        <a class="tombol tombol-putih px-3 text-lg"
           href="{{ route('reservasi.konfirmasi', [$ruangan, ...$jadwal, 'durasi' => ($durasiMenit - 30) / 60]) }}"
           aria-label="Kurangi durasi 30 menit">−</a>
    @else
        <button type="button" class="tombol tombol-putih px-3 text-lg opacity-50" aria-label="Kurangi durasi 30 menit" disabled>−</button>
    @endif
    <span class="font-semibold">{{ \App\Support\JadwalRuangan::teksDurasi($durasiMenit) }}</span>
    @if ($durasiMenit < \App\Support\JadwalRuangan::DURASI_MAKSIMAL * 60)
        <a class="tombol tombol-putih px-3 text-lg"
           href="{{ route('reservasi.konfirmasi', [$ruangan, ...$jadwal, 'durasi' => ($durasiMenit + 30) / 60]) }}"
           aria-label="Tambah durasi 30 menit">+</a>
    @else
        <button type="button" class="tombol tombol-putih px-3 text-lg opacity-50" aria-label="Tambah durasi 30 menit" disabled>+</button>
    @endif
</dd>
