@props(['jadwal', 'ruangan', 'nama', 'admin', 'tampilJam' => false])

@php
    $mulai = $jadwal['mulai'];
    $rentang = $mulai->format('H:i').' - '.$jadwal['selesai']->format('H:i');
@endphp

@if ($jadwal['terisi'][$ruangan->id])
    <span class="slot-jadwal slot-terisi">
        @if ($tampilJam)
            <span>{{ $rentang }}</span>
        @endif
        <span>Terisi</span>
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
