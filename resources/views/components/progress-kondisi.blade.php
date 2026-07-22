@props(['judul', 'jumlah', 'total', 'color'])

@php
    $pct = $total > 0 ? round(($jumlah / $total) * 100) : 0;
    $labels = [
        'success' => 'Baik',
        'warning' => 'Rusak Ringan',
        'danger'  => 'Rusak Berat',
    ];
@endphp

<div class="progress-kondisi-item">
    <div class="progress-kondisi-header">
        <span class="progress-kondisi-label">
            <span class="badge bg-{{ $color }} me-2" style="font-size:0.65rem;">{{ $pct }}%</span>
            {{ $judul }}
        </span>
        <span class="progress-kondisi-count">{{ $jumlah }} unit</span>
    </div>
    <div class="progress">
        <div class="progress-bar bg-{{ $color }}"
             role="progressbar"
             style="width: {{ $pct }}%"
             aria-valuenow="{{ $pct }}"
             aria-valuemin="0"
             aria-valuemax="100">
        </div>
    </div>
</div>
