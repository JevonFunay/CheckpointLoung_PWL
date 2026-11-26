<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class JadwalRuangan
{
    private const JAM_BUKA = 7;

    private const JAM_TUTUP = 3;

    public const DURASI_MAKSIMAL = 24 - self::JAM_BUKA + self::JAM_TUTUP;

    public static function tanggalOperasional(CarbonImmutable $waktu): CarbonImmutable
    {
        $tanggal = $waktu->startOfDay();

        return $waktu->hour < self::JAM_TUTUP ? $tanggal->subDay() : $tanggal;
    }

    public static function tanggalTerakhirPemesanan(CarbonImmutable $sekarang): CarbonImmutable
    {
        return $sekarang->startOfDay()->addDays(2);
    }

    public static function buka(CarbonImmutable $tanggal): CarbonImmutable
    {
        return $tanggal->setTime(self::JAM_BUKA, 0);
    }

    public static function tutup(CarbonImmutable $tanggal): CarbonImmutable
    {
        return $tanggal->addDay()->setTime(self::JAM_TUTUP, 0);
    }

    public static function pesanJikaLewatJamTutup(CarbonImmutable $mulai, CarbonImmutable $selesai): ?string
    {
        return $selesai->greaterThan(self::tutup(self::tanggalOperasional($mulai)))
            ? 'Durasi ini melewati jam tutup. Pesanan harus selesai paling lambat pukul 03:00 WIB.'
            : null;
    }

    public static function aturanDurasi(): array
    {
        return ['bail', 'required', 'numeric', 'min:1', 'max:'.self::DURASI_MAKSIMAL, 'multiple_of:0.5'];
    }

    public static function teksDurasi(int $menit): string
    {
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        return trim(($jam > 0 ? "$jam jam" : '').($sisa > 0 ? " $sisa menit" : ''));
    }
}
