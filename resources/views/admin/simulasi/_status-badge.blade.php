@php
    $statusClass = match ($status) {
        'Selesai' => 'bg-success',
        'Sedang Mengerjakan' => 'bg-warning text-dark',
        'Kesempatan Kedua' => 'bg-info text-dark',
        default => 'bg-secondary',
    };
@endphp
<span class="badge {{ $statusClass }}">{{ $status }}</span>
