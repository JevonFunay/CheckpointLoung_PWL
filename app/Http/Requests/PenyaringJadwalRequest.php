<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenyaringJadwalRequest extends FormRequest
{
    protected $redirectRoute = 'katalog';

    public function rules(): array
    {
        return [
            'tanggal' => ['sometimes', 'required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'durasi' => ['sometimes', 'required', 'integer', 'min:1'],
            'tipe_ruangan_id' => ['nullable', 'integer', 'exists:tipe_ruangan,id'],
        ];
    }

    public function messages(): array
    {
        return ['tanggal.after_or_equal' => 'Pilih tanggal hari ini atau sesudahnya.'];
    }
}
