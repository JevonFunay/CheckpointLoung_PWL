@props(['status'])

<span @class(['lencana', 'lencana-aktif' => $status === 'dipesan', 'lencana-nonaktif' => $status === 'dibatalkan'])>
    {{ ucfirst($status) }}
</span>
