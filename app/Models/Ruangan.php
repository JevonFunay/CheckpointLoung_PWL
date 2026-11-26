<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = ['kode', 'tipe_ruangan_id', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function tipeRuangan(): BelongsTo
    {
        return $this->belongsTo(TipeRuangan::class);
    }

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    public function namaTampilan(bool $admin = false): string
    {
        $nama = $this->tipeRuangan->nama;
        if ($admin) {
            return $nama.' '.$this->kode;
        }

        $ruanganSetipe = $this->tipeRuangan->ruangan;
        if ($ruanganSetipe->count() === 1) {
            return $nama;
        }

        return $nama.' '.$ruanganSetipe->where('id', '<=', $this->id)->count();
    }
}
