<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class JadwalReservasiRequest extends FormRequest
{
    protected $redirectRoute = 'katalog';

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi' => ['required', 'integer', 'min:1'],
        ];
    }

    /** @return array{CarbonImmutable, CarbonImmutable, int} */
    public function jadwal(): array
    {
        $data = $this->validated();
        $mulai = CarbonImmutable::createFromFormat('!Y-m-d H:i', $data['tanggal'].' '.$data['jam_mulai'], config('app.timezone'));
        $durasi = (int) $data['durasi'];

        if (! $mulai->isFuture()) {
            throw ValidationException::withMessages(['jam_mulai' => 'Pilih tanggal dan jam mulai yang masih akan datang.'])
                ->redirectTo(route('katalog'));
        }

        $batasWaktu = CarbonImmutable::parse('9999-12-31 23:59:59', config('app.timezone'));
        if ($durasi > (int) $mulai->diffInHours($batasWaktu)) {
            throw ValidationException::withMessages(['durasi' => 'Durasi terlalu panjang untuk tanggal yang dipilih.'])
                ->redirectTo(route('katalog'));
        }

        return [$mulai, $mulai->addHours($durasi), $durasi];
    }
}
