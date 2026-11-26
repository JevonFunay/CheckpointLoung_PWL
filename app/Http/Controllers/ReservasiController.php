<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalReservasiRequest;
use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use App\Support\JadwalRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function index(Request $request): View
    {
        $daftar = $request->user()->reservasi()->with('ruangan.tipeRuangan.ruangan:id,tipe_ruangan_id')
            ->latest('id')->simplePaginate(12);

        return view('reservasi.index', ['daftar' => $daftar, 'admin' => false]);
    }

    public function adminIndex(): View
    {
        Gate::authorize('viewAny', Reservasi::class);

        $daftar = Reservasi::with(['pelanggan', 'ruangan.tipeRuangan'])
            ->latest('id')->simplePaginate(12);

        return view('reservasi.index', ['daftar' => $daftar, 'admin' => true]);
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        return view('reservasi.show', [
            'reservasi' => $reservasi->load(['pelanggan', 'ruangan.tipeRuangan.ruangan:id,tipe_ruangan_id']),
            'admin' => $request->user()->role === 'admin',
        ]);
    }

    public function konfirmasi(JadwalReservasiRequest $request, Ruangan $ruangan): Response
    {
        [$mulai, $selesai, $durasiMenit] = $request->jadwal(cekJamTutup: false);
        $jadwal = $request->validated();
        $tautanKatalog = $this->tautanKatalog($mulai);
        $peringatan = JadwalRuangan::pesanJikaLewatJamTutup($mulai, $selesai)
            ?? $this->pesanJikaTidakTersedia($ruangan, $mulai, $selesai);

        $ruangan->load('tipeRuangan.ruangan:id,tipe_ruangan_id');
        $harga = $ruangan->tipeRuangan->harga_per_jam;
        $total = Reservasi::hitungTotal($harga, $durasiMenit);

        return response()
            ->view('reservasi.konfirmasi', compact('ruangan', 'mulai', 'selesai', 'durasiMenit', 'harga', 'total', 'jadwal', 'tautanKatalog', 'peringatan'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function store(JadwalReservasiRequest $request, Ruangan $ruangan): RedirectResponse
    {
        $hargaTampil = $request->validate(['harga_tampil' => ['required', 'integer', 'min:1']])['harga_tampil'];
        $jadwal = $request->validated();

        $reservasi = DB::transaction(function () use ($request, $ruangan, $jadwal, $hargaTampil) {
            // SQLite sudah memperoleh kunci tulis saat BEGIN IMMEDIATE.
            $ruangan = Ruangan::lockForUpdate()->findOrFail($ruangan->id);
            [$mulai, $selesai, $durasiMenit] = $request->jadwal();

            if ($pesan = $this->pesanJikaTidakTersedia($ruangan, $mulai, $selesai)) {
                throw ValidationException::withMessages(['ruangan' => $pesan])
                    ->redirectTo($this->tautanKatalog($mulai));
            }

            $harga = TipeRuangan::lockForUpdate()->findOrFail($ruangan->tipe_ruangan_id)->harga_per_jam;
            if ($harga !== (int) $hargaTampil) {
                throw ValidationException::withMessages(['harga_tampil' => 'Tarif berubah. Periksa total baru sebelum mengonfirmasi.'])
                    ->redirectTo(route('reservasi.konfirmasi', [$ruangan, ...$jadwal]));
            }

            return $request->user()->reservasi()->create([
                'ruangan_id' => $ruangan->id,
                'mulai' => $mulai,
                'selesai' => $selesai,
                'harga_per_jam' => $harga,
                'total_harga' => Reservasi::hitungTotal($harga, $durasiMenit),
                'status' => Reservasi::DIPESAN,
            ]);
        }, 3);

        return redirect()->route('reservasi.show', $reservasi)->with('success', 'Reservasi berhasil dibuat.');
    }

    public function batalkan(Reservasi $reservasi): RedirectResponse
    {
        Gate::authorize('batalkan', $reservasi);

        $dibatalkan = DB::transaction(function () use ($reservasi) {
            $reservasi = Reservasi::lockForUpdate()->findOrFail($reservasi->id);
            if (! $reservasi->bisaDibatalkan()) {
                return false;
            }

            return $reservasi->update(['status' => Reservasi::DIBATALKAN]);
        }, 3);

        if (! $dibatalkan) {
            return redirect()->route('reservasi.show', $reservasi)
                ->withErrors(['status' => 'Hanya reservasi yang masih berstatus dipesan dan belum dimulai yang bisa dibatalkan.']);
        }

        return redirect()->route('reservasi.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    private function pesanJikaTidakTersedia(Ruangan $ruangan, CarbonImmutable $mulai, CarbonImmutable $selesai): ?string
    {
        if (! $ruangan->aktif) {
            return 'Ruangan ini sedang nonaktif. Silakan pilih ruangan lain.';
        }

        $bentrok = $ruangan->reservasi()->bentrok($mulai, $selesai)->orderBy('mulai')->first(['mulai']);
        if ($bentrok === null) {
            return null;
        }

        if ($bentrok->mulai->lessThanOrEqualTo($mulai)) {
            return 'Ruangan sudah dipesan pada jam mulai yang dipilih. Silakan pilih slot lain.';
        }

        return 'Durasi ini bentrok dengan reservasi yang mulai pukul '.$bentrok->mulai->format('H:i')
            .' WIB. Pilih durasi yang selesai paling lambat pada jam tersebut.';
    }

    private function tautanKatalog(CarbonImmutable $mulai): string
    {
        return route('katalog', ['tanggal' => JadwalRuangan::tanggalOperasional($mulai)->toDateString()]);
    }
}
