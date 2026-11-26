<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    public const DIPESAN = 'dipesan';

    public const DIBATALKAN = 'dibatalkan';

    protected $table = 'reservasi';

    protected $fillable = ['ruangan_id', 'mulai', 'selesai', 'harga_per_jam', 'total_harga', 'status'];

    protected function casts(): array
    {
        return ['mulai' => 'immutable_datetime', 'selesai' => 'immutable_datetime'];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function scopeBentrok(Builder $query, CarbonImmutable $mulai, CarbonImmutable $selesai): Builder
    {
        return $query->where('status', self::DIPESAN)
            ->where('mulai', '<', $selesai)
            ->where('selesai', '>', $mulai);
    }

    public function tumpangTindih(CarbonImmutable $mulai, CarbonImmutable $selesai): bool
    {
        return $this->mulai->lessThan($selesai) && $this->selesai->greaterThan($mulai);
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === self::DIPESAN && $this->mulai->isFuture();
    }

    public static function hitungTotal(int $hargaPerJam, int $durasiMenit): int
    {
        return intdiv($hargaPerJam * $durasiMenit + 30, 60);
    }
}
