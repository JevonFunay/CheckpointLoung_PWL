<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalReservasiRequest;
use App\Http\Requests\PenyaringJadwalRequest;
use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use App\Support\JadwalRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function beranda(PenyaringJadwalRequest $request): View
    {
        return $this->halamanJadwal($request, true);
    }

    public function index(PenyaringJadwalRequest $request): View
    {
        return $this->halamanJadwal($request, false);
    }

    public function tersedia(JadwalReservasiRequest $request): View
    {
        [$mulai, $selesai, $durasiMenit] = $request->jadwal();

        $ruanganTersedia = Ruangan::with('tipeRuangan.ruangan:id,tipe_ruangan_id')
            ->where('aktif', true)
            ->whereDoesntHave('reservasi', fn ($query) => $query->bentrok($mulai, $selesai))
            ->orderBy('tipe_ruangan_id')->orderBy('kode')->get();

        return view('katalog.tersedia', [
            'ruanganTersedia' => $ruanganTersedia,
            'jadwal' => $request->validated(),
            'mulai' => $mulai,
            'selesai' => $selesai,
            'durasiMenit' => $durasiMenit,
            'hariOperasional' => JadwalRuangan::tanggalOperasional($mulai),
        ]);
    }

    private function halamanJadwal(PenyaringJadwalRequest $request, bool $beranda): View
    {
        $filter = $request->validated();
        $sekarang = CarbonImmutable::now(config('app.timezone'));
        $hariBerjalan = JadwalRuangan::tanggalOperasional($sekarang);
        $hari = isset($filter['tanggal']) ? CarbonImmutable::parse($filter['tanggal'], $sekarang->timezone) : $hariBerjalan;
        $tipeTerpilih = isset($filter['tipe_ruangan_id']) ? (int) $filter['tipe_ruangan_id'] : null;
        $buka = JadwalRuangan::buka($hari);
        $tutup = JadwalRuangan::tutup($hari);

        $ruangan = Ruangan::with('tipeRuangan.ruangan:id,tipe_ruangan_id')->where('aktif', true)
            ->with(['reservasi' => fn ($query) => $query->bentrok($buka, $tutup)
                ->select(['ruangan_id', 'mulai', 'selesai'])->orderBy('mulai')])
            ->when($tipeTerpilih, fn ($query) => $query->where('tipe_ruangan_id', $tipeTerpilih))
            ->orderBy('tipe_ruangan_id')->orderBy('kode')->get();

        $admin = $request->user()?->role === 'admin';
        $namaRuangan = $ruangan->mapWithKeys(fn (Ruangan $ruang) => [$ruang->id => $ruang->namaTampilan($admin)]);
        $slot = $this->susunSlot($ruangan, $buka, $tutup, $sekarang);

        $pilihanTanggal = [
            'Hari Ini' => $sekarang->toDateString(),
            'Besok' => $sekarang->addDay()->toDateString(),
            'Lusa' => JadwalRuangan::tanggalTerakhirPemesanan($sekarang)->toDateString(),
        ];
        if (! $hariBerjalan->isSameDay($sekarang)) {
            $pilihanTanggal = ['Jadwal Semalam' => $hariBerjalan->toDateString(), ...$pilihanTanggal];
        }

        return view('katalog.index', [
            'tipeRuangan' => $this->daftarTipe(),
            ...compact('beranda', 'hari', 'pilihanTanggal', 'ruangan', 'namaRuangan', 'slot', 'admin'),
        ]);
    }

    private function susunSlot(Collection $ruangan, CarbonImmutable $buka, CarbonImmutable $tutup, CarbonImmutable $sekarang): array
    {
        $slot = [];
        for ($mulai = $buka; $mulai->lessThan($tutup); $mulai = $mulai->addHour()) {
            if ($mulai->lessThanOrEqualTo($sekarang)) {
                continue;
            }

            $selesai = $mulai->addHour();
            $terisi = $ruangan->mapWithKeys(fn (Ruangan $ruang) => [
                $ruang->id => $ruang->reservasi->contains(fn (Reservasi $pesanan) => $pesanan->tumpangTindih($mulai, $selesai)),
            ]);
            $slot[] = compact('mulai', 'selesai', 'terisi');
        }

        return $slot;
    }

    private function daftarTipe(): Collection
    {
        return TipeRuangan::withCount(['ruangan as ruangan_aktif_count' => fn ($query) => $query->where('aktif', true)])
            ->orderBy('harga_per_jam')->orderBy('nama')->get();
    }
}
