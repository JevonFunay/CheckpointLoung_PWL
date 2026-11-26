<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalReservasiRequest;
use App\Http\Requests\PenyaringJadwalRequest;
use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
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
        [$mulai, $selesai, $durasi] = $request->jadwal();

        $ruanganTersedia = Ruangan::with('tipeRuangan')
            ->where('aktif', true)
            ->whereDoesntHave('reservasi', fn ($query) => $query->bentrok($mulai, $selesai))
            ->orderBy('tipe_ruangan_id')->orderBy('kode')->get();

        return view('katalog.tersedia', [
            'ruanganTersedia' => $ruanganTersedia,
            'jadwal' => $request->validated(),
            'mulai' => $mulai,
            'selesai' => $selesai,
            'durasi' => $durasi,
        ]);
    }

    private function halamanJadwal(PenyaringJadwalRequest $request, bool $beranda): View
    {
        $filter = $request->validated();
        $sekarang = CarbonImmutable::now(config('app.timezone'));
        $hari = CarbonImmutable::parse($filter['tanggal'] ?? $sekarang->toDateString(), $sekarang->timezone);
        $durasi = (int) ($filter['durasi'] ?? 1);
        $tipeTerpilih = isset($filter['tipe_ruangan_id']) ? (int) $filter['tipe_ruangan_id'] : null;
        $batas = CarbonImmutable::parse('9999-12-31 23:59:59', $sekarang->timezone);

        if ($durasi > (int) $hari->diffInHours($batas)) {
            throw ValidationException::withMessages(['durasi' => 'Durasi terlalu panjang untuk tanggal yang dipilih.'])
                ->redirectTo(route('katalog'));
        }

        $ruangan = Ruangan::with('tipeRuangan')->where('aktif', true)
            ->when($tipeTerpilih, fn ($query) => $query->where('tipe_ruangan_id', $tipeTerpilih))
            ->orderBy('tipe_ruangan_id')->orderBy('kode')->get();

        if ($ruangan->isNotEmpty()) {
            $akhirJadwal = $hari->setTime(23, 30)->addHours($durasi);
            // Ambil semua reservasi aktif yang bisa memengaruhi jadwal dalam satu kueri.
            $ruangan->load(['reservasi' => fn ($query) => $query->bentrok($hari, $akhirJadwal->min($batas))
                ->select(['ruangan_id', 'mulai', 'selesai'])]);
        }

        $slot = [];
        $awalPeriode = [];
        for ($menit = 0; $menit < 24 * 60; $menit += 30) {
            $mulai = $hari->addMinutes($menit);
            $selesai = $mulai->addHours($durasi);
            if ($mulai->lessThanOrEqualTo($sekarang) || $selesai->greaterThan($batas)) {
                continue;
            }

            $terisi = $ruangan->mapWithKeys(fn (Ruangan $ruang) => [
                $ruang->id => $ruang->reservasi->contains(fn (Reservasi $pesanan) => $pesanan->tumpangTindih($mulai, $selesai)),
            ]);
            $slot[] = compact('mulai', 'selesai', 'terisi');
            $awalPeriode[intdiv($mulai->hour, 6)] ??= $mulai->format('Hi');
        }

        return view('katalog.index', [
            'tipeRuangan' => $this->daftarTipe(),
            ...compact('beranda', 'hari', 'durasi', 'tipeTerpilih', 'ruangan', 'slot', 'awalPeriode'),
        ]);
    }

    private function daftarTipe(): Collection
    {
        return TipeRuangan::withCount(['ruangan as ruangan_aktif_count' => fn ($query) => $query->where('aktif', true)])
            ->orderBy('harga_per_jam')->orderBy('nama')->get();
    }
}
