<section id="cek-jadwal" class="panel mt-10 min-w-0 scroll-mt-5 sm:mt-12" aria-labelledby="judul-jadwal">
    <div class="flex flex-wrap items-center justify-between gap-3 p-5 sm:px-7">
        <div>
            <h2 id="judul-jadwal" class="judul-bagian">Pilih jadwal</h2>
            <p class="mt-1 text-sm text-slate-600">Buka 07:00–03:00 WIB hari berikutnya. Klik slot tersedia untuk memesan.</p>
        </div>
        <nav aria-label="Pilih hari reservasi" class="flex flex-wrap gap-2">
            @foreach ($pilihanTanggal as $label => $tanggal)
                <a @class(['tombol', 'tombol-utama' => $hari->toDateString() === $tanggal, 'tombol-putih' => $hari->toDateString() !== $tanggal])
                   @if ($hari->toDateString() === $tanggal) aria-current="date" @endif
                   href="{{ route('katalog', ['tanggal' => $tanggal]) }}#cek-jadwal">{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-y border-slate-200 bg-slate-50 px-5 py-3 sm:px-7">
        <p id="tanggal-jadwal" class="text-sm font-semibold text-slate-800">
            {{ $hari->locale('id')->translatedFormat('l, j F Y') }} · WIB
        </p>
        <div class="flex flex-wrap gap-2" aria-label="Keterangan status">
            <span class="lencana lencana-aktif">Tersedia</span>
            <span class="lencana bg-rose-50 text-rose-800">Terisi</span>
        </div>
    </div>

    @if ($ruangan->isEmpty())
        <p class="p-5 text-slate-600 sm:p-7">Belum ada ruangan aktif untuk tipe ini.</p>
    @elseif ($slot === [])
        <p class="p-5 text-slate-600 sm:p-7">Tidak ada slot yang dapat dipilih untuk tanggal ini. Coba pilih tanggal lain.</p>
    @else
        <div class="hidden lg:block">
            @foreach ($ruangan->chunk(8) as $kelompok)
                <table class="jadwal-ruangan w-full table-fixed text-left text-sm" aria-labelledby="tanggal-jadwal">
                    <thead>
                        <tr>
                            <th scope="col" class="w-32">Jam (WIB)</th>
                            @foreach ($kelompok as $ruang)
                                <th scope="col">
                                    <span class="block break-words font-bold leading-snug text-slate-950">{{ $namaRuangan[$ruang->id] }}</span>
                                    <span class="mt-1 block break-words font-medium text-indigo-800">Rp{{ number_format($ruang->tipeRuangan->harga_per_jam, 0, ',', '.') }}/jam</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($slot as $jadwal)
                            @continue($jadwal['tambahan'] && $kelompok->only(array_keys($jadwal['tambahan']))->isEmpty())
                            <tr>
                                <th scope="row" class="whitespace-nowrap font-semibold">{{ $jadwal['mulai']->format('H:i') }} - {{ $jadwal['selesai']->format('H:i') }}</th>
                                @foreach ($kelompok as $ruang)
                                    <td>
                                        @if ($jadwal['tambahan'] === null || isset($jadwal['tambahan'][$ruang->id]))
                                            <x-pilihan-jam :jadwal="$jadwal" :ruangan="$ruang" :nama="$namaRuangan[$ruang->id]" :admin="$admin" />
                                        @else
                                            <span class="block text-center text-slate-500" aria-hidden="true">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>

        <div class="divide-y divide-slate-200 lg:hidden">
            @foreach ($ruangan as $ruang)
                <section class="p-5 sm:px-7">
                    <h3 class="font-bold text-slate-950">{{ $namaRuangan[$ruang->id] }}</h3>
                    <p class="mt-1 text-sm font-medium text-indigo-800">Rp{{ number_format($ruang->tipeRuangan->harga_per_jam, 0, ',', '.') }}/jam</p>
                    <ul class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ($slot as $jadwal)
                            @continue($jadwal['tambahan'] && ! isset($jadwal['tambahan'][$ruang->id]))
                            <li>
                                <x-pilihan-jam :jadwal="$jadwal" :ruangan="$ruang" :nama="$namaRuangan[$ruang->id]" :admin="$admin" tampil-jam />
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
</section>
