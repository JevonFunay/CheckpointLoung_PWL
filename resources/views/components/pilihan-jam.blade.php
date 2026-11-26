@props(['jadwal', 'ruangan', 'nama', 'admin', 'tampilJam' => false])

@php
    $mulai = $jadwal['mulai'];
    $rentang = $mulai->format('H:i').' - '.$jadwal['selesai']->format('H:i');
    $pesanan = $jadwal['terisi'][$ruangan->id];
@endphp

@if ($pesanan)
    <span class="slot-jadwal slot-terisi">
        @if ($tampilJam)
            <span>{{ $rentang }}</span>
        @endif
        <span>Terisi</span>
        @if ($pesanan->mulai->minute !== 0 || $pesanan->selesai->minute !== 0)
            <span class="whitespace-nowrap text-xs font-medium">{{ $pesanan->mulai->format('H:i') }} - {{ $pesanan->selesai->format('H:i') }}</span>
        @endif
    </span>
@elseif ($admin)
    <span class="slot-jadwal slot-tersedia">
        @if ($tampilJam)
            <span>{{ $rentang }}</span>
        @endif
        <span>Tersedia</span>
    </span>
@else
    <a class="slot-jadwal slot-tersedia" aria-label="Pilih {{ $nama }}, {{ $rentang }} WIB"
       href="{{ route('reservasi.konfirmasi', [$ruangan, 'tanggal' => $mulai->toDateString(), 'jam_mulai' => $mulai->format('H:i')]) }}">
        @if ($tampilJam)
            <span>{{ $rentang }}</span>
        @endif
        <span>Tersedia</span>
    </a>
@endif
