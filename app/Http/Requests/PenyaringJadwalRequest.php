<?php

namespace App\Http\Requests;

use App\Support\JadwalRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

class PenyaringJadwalRequest extends FormRequest
{
    protected $redirectRoute = 'katalog';

    public function rules(): array
    {
        $sekarang = CarbonImmutable::now(config('app.timezone'));
        $tanggalBerjalan = JadwalRuangan::tanggalOperasional($sekarang);
        $tanggalTerakhir = JadwalRuangan::tanggalTerakhirPemesanan($sekarang);

        return [
            'tanggal' => ['sometimes', 'required', 'date_format:Y-m-d', 'after_or_equal:'.$tanggalBerjalan->toDateString(), 'before_or_equal:'.$tanggalTerakhir->toDateString()],
            'tipe_ruangan_id' => ['nullable', 'integer', 'exists:tipe_ruangan,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.after_or_equal' => 'Pilih tanggal operasional yang masih berlaku atau sesudahnya.',
            'tanggal.before_or_equal' => 'Jadwal hanya tersedia sampai lusa.',
        ];
    }
}
