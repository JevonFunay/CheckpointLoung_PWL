<?php

namespace App\Http\Requests;

use App\Support\JadwalRuangan;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class JadwalReservasiRequest extends FormRequest
{
    protected $redirectRoute = 'katalog';

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('reservasi.konfirmasi')) {
            $this->mergeIfMissing(['durasi' => 1]);
        }
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam_mulai' => ['bail', 'required', 'date_format:H:i', 'regex:/^[0-9]{2}:00$/'],
            'durasi' => JadwalRuangan::aturanDurasi(),
        ];
    }

    public function messages(): array
    {
        return [
            'jam_mulai.regex' => 'Pilih jam mulai pada menit 00, misalnya 19:00.',
            'durasi.integer' => 'Pilih durasi dalam kelipatan 1 jam.',
        ];
    }

    /** @return array{CarbonImmutable, CarbonImmutable, int} */
    public function jadwal(bool $cekJamTutup = true): array
    {
        $data = $this->validated();
        $mulai = CarbonImmutable::createFromFormat('!Y-m-d H:i', $data['tanggal'].' '.$data['jam_mulai'], config('app.timezone'));
        $durasiMenit = (int) $data['durasi'] * 60;

        if (! $mulai->isFuture()) {
            throw ValidationException::withMessages(['jam_mulai' => 'Pilih tanggal dan jam mulai yang masih akan datang.'])
                ->redirectTo(route('katalog'));
        }

        $tanggalOperasional = JadwalRuangan::tanggalOperasional($mulai);
        $sekarang = CarbonImmutable::now($mulai->timezone);
        if ($tanggalOperasional->greaterThan(JadwalRuangan::tanggalTerakhirPemesanan($sekarang))) {
            throw ValidationException::withMessages(['tanggal' => 'Reservasi hanya tersedia sampai lusa.'])
                ->redirectTo(route('katalog'));
        }

        $tutup = JadwalRuangan::tutup($tanggalOperasional);
        if ($mulai->lessThan(JadwalRuangan::buka($tanggalOperasional)) || $mulai->greaterThanOrEqualTo($tutup)) {
            throw ValidationException::withMessages(['jam_mulai' => 'Ruangan buka pukul 07:00 sampai 03:00 WIB hari berikutnya.'])
                ->redirectTo(route('katalog'));
        }

        $selesai = $mulai->addMinutes($durasiMenit);
        if ($cekJamTutup) {
            if ($pesan = JadwalRuangan::pesanJikaLewatJamTutup($mulai, $selesai)) {
                throw ValidationException::withMessages(['durasi' => $pesan])->redirectTo(route('katalog'));
            }
        }

        return [$mulai, $selesai, $durasiMenit];
    }
}
