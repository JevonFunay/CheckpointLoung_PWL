<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeRuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TipeRuanganController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['can:kelola-master'];
    }

    public function index(): View
    {
        $daftar = TipeRuangan::withCount('ruangan')->orderBy('harga_per_jam')->simplePaginate(12);

        return view('admin.tipe.index', compact('daftar'));
    }

    public function create(): View
    {
        return view('admin.tipe.form', ['tipe' => new TipeRuangan]);
    }

    public function store(Request $request): RedirectResponse
    {
        TipeRuangan::create($this->validasi($request));

        return redirect()->route('admin.tipe-ruangan.index')->with('success', 'Tipe ruangan berhasil ditambahkan.');
    }

    public function edit(TipeRuangan $tipeRuangan): View
    {
        return view('admin.tipe.form', ['tipe' => $tipeRuangan]);
    }

    public function update(Request $request, TipeRuangan $tipeRuangan): RedirectResponse
    {
        $tipeRuangan->update($this->validasi($request, $tipeRuangan));

        return redirect()->route('admin.tipe-ruangan.index')->with('success', 'Tipe ruangan berhasil diperbarui.');
    }

    public function destroy(TipeRuangan $tipeRuangan): RedirectResponse
    {
        $dihapus = DB::transaction(function () use ($tipeRuangan) {
            $tipe = TipeRuangan::lockForUpdate()->findOrFail($tipeRuangan->id);

            return ! $tipe->ruangan()->exists() && $tipe->delete();
        });

        if (! $dihapus) {
            return redirect()->route('admin.tipe-ruangan.index')
                ->withErrors(['tipe' => 'Tipe ini masih dipakai oleh ruangan fisik.']);
        }

        return redirect()->route('admin.tipe-ruangan.index')->with('success', 'Tipe ruangan berhasil dihapus.');
    }

    private function validasi(Request $request, ?TipeRuangan $tipe = null): array
    {
        $namaUnik = Rule::unique('tipe_ruangan', 'nama');
        if ($tipe) {
            $namaUnik->ignore($tipe);
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', $namaUnik],
            'kapasitas' => ['required', 'string', 'max:40'],
            'konsol' => ['required', 'string', 'max:120'],
            'tv' => ['required', 'string', 'max:80'],
            'fasilitas' => ['required', 'string', 'max:1000'],
            'harga_per_jam' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);
    }
}
