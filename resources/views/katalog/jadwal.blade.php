<section id="cek-jadwal" class="panel mt-6 min-w-0 scroll-mt-5" aria-labelledby="judul-jadwal">
    <div class="p-5 sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="judul-jadwal" class="judul-bagian">Jadwal ruangan</h2>
                <p class="mt-1 text-slate-600">Klik slot tersedia untuk memilih ruangan dan jam bermain.</p>
            </div>
            <nav aria-label="Pilihan tanggal cepat" class="flex flex-wrap gap-2">
                @foreach (['Hari ini' => now()->toDateString(), 'Besok' => now()->addDay()->toDateString()] as $label => $tanggalCepat)
                    <a @class(['tombol', 'tombol-utama' => $hari->toDateString() === $tanggalCepat, 'tombol-putih' => $hari->toDateString() !== $tanggalCepat])
                       @if ($hari->toDateString() === $tanggalCepat) aria-current="date" @endif
                       href="{{ route('katalog', ['tanggal' => $tanggalCepat, 'durasi' => $durasi, 'tipe_ruangan_id' => $tipeTerpilih]) }}#cek-jadwal">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
        <form action="{{ route('katalog') }}#cek-jadwal" method="GET" class="mt-5 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.2fr_auto]" data-penyaring-jadwal>
            <x-kolom name="tanggal" label="Tanggal" type="date" :value="$hari->toDateString()" :min="now()->toDateString()" required />
            <div>
                <label for="durasi" class="label">Durasi (jam)</label>
                <div class="flex items-center gap-2">
                    <button class="tombol tombol-putih hidden shrink-0 px-3 text-lg" type="button" data-langkah="-1" aria-label="Kurangi durasi">−</button>
                    <input id="durasi" name="durasi" class="isian min-w-0" type="number" min="1" step="1" value="{{ $durasi }}" required>
                    <button class="tombol tombol-putih hidden shrink-0 px-3 text-lg" type="button" data-langkah="1" aria-label="Tambah durasi">+</button>
                </div>
            </div>
            <div>
                <label for="tipe_ruangan_id" class="label">Tipe ruangan</label>
                <select id="tipe_ruangan_id" name="tipe_ruangan_id" class="isian">
                    <option value="">Semua tipe ruangan</option>
                    @foreach ($tipeRuangan as $tipe)
                        <option value="{{ $tipe->id }}" @selected($tipeTerpilih === $tipe->id)>{{ $tipe->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button class="tombol tombol-utama" type="submit">Tampilkan jadwal</button>
        </form>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-y border-slate-200 bg-slate-50 px-5 py-3 sm:px-7">
        <p id="tanggal-jadwal" class="text-sm font-semibold text-slate-800">
            {{ $hari->locale('id')->translatedFormat('l, j F Y') }} · {{ $durasi }} jam · WIB
        </p>
        <div class="flex flex-wrap gap-2" aria-label="Keterangan status">
            <span class="lencana lencana-aktif">Tersedia</span>
            <span class="lencana bg-rose-50 text-rose-800">Terisi</span>
        </div>
    </div>

    @if ($ruangan->isEmpty())
        <p class="p-5 text-slate-600 sm:p-7">Belum ada ruangan aktif untuk tipe ini.</p>
    @elseif ($slot === [])
        <p class="p-5 text-slate-600 sm:p-7">Tidak ada slot untuk tanggal dan durasi ini. Coba pilih tanggal lain.</p>
    @else
        @if (count($awalPeriode) > 1)
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 border-b border-slate-200 px-5 py-2.5 text-sm sm:px-7" aria-label="Lompat ke bagian jadwal">
                <span class="text-slate-600">Lompat ke</span>
                @foreach ($awalPeriode as $periode => $kodeSlot)
                    <a class="rounded-md px-2 py-1 font-semibold text-indigo-700 hover:bg-indigo-50" href="#slot-{{ $kodeSlot }}">{{ ['Dini hari', 'Pagi', 'Siang', 'Malam'][$periode] }}</a>
                @endforeach
            </nav>
        @endif
        <p class="border-b border-slate-200 px-5 py-2 text-sm text-slate-600 sm:px-7 lg:hidden">Geser tabel untuk melihat ruangan lainnya.</p>
        <div class="max-h-[32rem] overflow-auto rounded-b-2xl" tabindex="0" role="region" aria-labelledby="judul-jadwal tanggal-jadwal">
            <table class="jadwal-ruangan w-full text-left text-sm">
                <thead>
                    <tr>
                        <th scope="col" class="kolom-jam">Jam (WIB)</th>
                        @foreach ($ruangan as $ruang)
                            <th scope="col" class="min-w-[8rem]">
                                <span class="block font-bold text-slate-950">{{ $ruang->kode }}</span>
                                <span class="block font-medium leading-snug text-slate-700">{{ $ruang->tipeRuangan->nama }}</span>
                                <span class="mt-1 block whitespace-nowrap font-medium text-indigo-800">Rp{{ number_format($ruang->tipeRuangan->harga_per_jam, 0, ',', '.') }}/jam</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $bisaMemesan = auth()->user()?->role !== 'admin';
                    @endphp
                    @foreach ($slot as $jadwal)
                        @php
                            $mulai = $jadwal['mulai'];
                            $selesai = $jadwal['selesai'];
                            $rentangJam = $mulai->format('H:i').'–'.$selesai->format($mulai->isSameDay($selesai) ? 'H:i' : 'd/m H:i');
                        @endphp
                        <tr id="slot-{{ $mulai->format('Hi') }}">
                            <th scope="row" class="kolom-jam whitespace-nowrap font-semibold">{{ $rentangJam }}</th>
                            @foreach ($ruangan as $ruang)
                                <td>
                                    @if ($jadwal['terisi'][$ruang->id])
                                        <span class="slot-jadwal slot-terisi">Terisi</span>
                                    @elseif ($bisaMemesan)
                                        <a class="slot-jadwal slot-tersedia" aria-label="Pilih {{ $ruang->kode }}, {{ $rentangJam }} WIB"
                                           href="{{ route('reservasi.konfirmasi', [$ruang, 'tanggal' => $hari->toDateString(), 'jam_mulai' => $mulai->format('H:i'), 'durasi' => $durasi]) }}">Tersedia</a>
                                    @else
                                        <span class="slot-jadwal slot-tersedia">Tersedia</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<script>
    const formJadwal = document.querySelector('[data-penyaring-jadwal]');
    const inputDurasi = formJadwal.elements.namedItem('durasi');

    for (const tombol of formJadwal.querySelectorAll('[data-langkah]')) {
        tombol.classList.remove('hidden');
        tombol.addEventListener('click', () => {
            inputDurasi.stepUp(Number(tombol.dataset.langkah));
        });
    }
</script>
