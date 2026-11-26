<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeRuangan extends Model
{
    protected $table = 'tipe_ruangan';

    protected $fillable = ['nama', 'kapasitas', 'konsol', 'tv', 'fasilitas', 'harga_per_jam'];

    protected function casts(): array
    {
        return ['harga_per_jam' => 'integer'];
    }

    public function ruangan(): HasMany
    {
        return $this->hasMany(Ruangan::class);
    }
}
