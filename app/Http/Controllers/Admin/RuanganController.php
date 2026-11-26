<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RuanganController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['can:kelola-master'];
    }

    public function index(): View
    {
        $daftar = Ruangan::with('tipeRuangan')->withCount('reservasi')->orderBy('kode')->simplePaginate(12);

        return view('admin.ruangan.index', compact('daftar'));
    }

    public function create(): View
    {
        return $this->form(new Ruangan(['aktif' => true]));
    }

    public function store(Request $request): RedirectResponse
    {
        DB::transaction(fn () => Ruangan::create($this->validasi($request)));

        return redirect()->route('admin.ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan): View
    {
        return $this->form($ruangan);
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        DB::transaction(function () use ($request, $ruangan) {
            $ruangan = Ruangan::lockForUpdate()->findOrFail($ruangan->id);
            $data = $this->validasi($request, $ruangan);
            $ruangan->fill($data);

            if ($ruangan->isDirty(['kode', 'tipe_ruangan_id']) && $ruangan->reservasi()->exists()) {
                throw ValidationException::withMessages(['kode' => 'Kode dan tipe ruangan sudah tercatat di riwayat reservasi.']);
            }

            $ruangan->save();
        });

        return redirect()->route('admin.ruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        $dihapus = DB::transaction(function () use ($ruangan) {
            $ruangan = Ruangan::lockForUpdate()->findOrFail($ruangan->id);

            return ! $ruangan->reservasi()->exists() && $ruangan->delete();
        });

        if (! $dihapus) {
            return redirect()->route('admin.ruangan.index')
                ->withErrors(['ruangan' => 'Ruangan ini punya riwayat reservasi. Ubah status menjadi Nonaktif untuk menutup pemesanan.']);
        }

        return redirect()->route('admin.ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    private function form(Ruangan $ruangan): View
    {
        return view('admin.ruangan.form', [
            'ruangan' => $ruangan,
            'daftarTipe' => TipeRuangan::orderBy('nama')->get(),
            'punyaRiwayat' => $ruangan->exists && $ruangan->reservasi()->exists(),
        ]);
    }

    private function validasi(Request $request, ?Ruangan $ruangan = null): array
    {
        $kode = $request->input('kode');
        if (is_string($kode)) {
            $request->merge(['kode' => strtoupper($kode)]);
        }
        $kodeUnik = Rule::unique('ruangan', 'kode');
        if ($ruangan) {
            $kodeUnik->ignore($ruangan);
        }

        return $request->validate([
            'kode' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/', $kodeUnik],
            'tipe_ruangan_id' => ['required', 'integer', 'exists:tipe_ruangan,id'],
            'aktif' => ['required', 'boolean'],
        ]);
    }
}
