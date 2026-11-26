<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalReservasiRequest;
use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function index(Request $request): View
    {
        $daftar = $request->user()->reservasi()->with('ruangan.tipeRuangan')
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
            'reservasi' => $reservasi->load(['pelanggan', 'ruangan.tipeRuangan']),
            'admin' => $request->user()->role === 'admin',
        ]);
    }

    public function konfirmasi(JadwalReservasiRequest $request, Ruangan $ruangan): View|RedirectResponse
    {
        [$mulai, $selesai, $durasi] = $request->jadwal();
        $jadwal = $request->validated();

        if ($pesan = $this->pesanJikaTidakTersedia($ruangan, $mulai, $selesai)) {
            return redirect()->route('katalog', $request->safe()->only(['tanggal', 'durasi']))
                ->withErrors(['ruangan' => $pesan]);
        }

        $ruangan->load('tipeRuangan');
        $harga = $ruangan->tipeRuangan->harga_per_jam;
        $total = $harga * $durasi;

        return view('reservasi.konfirmasi', compact('ruangan', 'mulai', 'selesai', 'durasi', 'harga', 'total', 'jadwal'));
    }

    public function store(JadwalReservasiRequest $request, Ruangan $ruangan): RedirectResponse
    {
        $hargaTampil = $request->validate(['harga_tampil' => ['required', 'integer', 'min:1']])['harga_tampil'];
        $jadwal = $request->validated();

        $reservasi = DB::transaction(function () use ($request, $ruangan, $jadwal, $hargaTampil) {
            // SQLite sudah memperoleh kunci tulis saat BEGIN IMMEDIATE.
            $ruangan = Ruangan::lockForUpdate()->findOrFail($ruangan->id);
            [$mulai, $selesai, $durasi] = $request->jadwal();

            if ($pesan = $this->pesanJikaTidakTersedia($ruangan, $mulai, $selesai)) {
                throw ValidationException::withMessages(['ruangan' => $pesan])
                    ->redirectTo(route('katalog', $request->safe()->only(['tanggal', 'durasi'])));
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
                'total_harga' => $harga * $durasi,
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

        if ($ruangan->reservasi()->bentrok($mulai, $selesai)->exists()) {
            return 'Jadwal ruangan ini sudah dipesan. Silakan pilih ruangan atau jam lain.';
        }

        return null;
    }
}
