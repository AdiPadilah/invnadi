@props(['text', 'total', 'route', 'icon', 'color'])

@php
    $gradients = [
        'primary'   => 'stat-card-1',
        'secondary' => 'stat-card-2',
        'success'   => 'stat-card-3',
        'danger'    => 'stat-card-4',
        'warning'   => 'stat-card-4',
        'info'      => 'stat-card-2',
    ];
    $gradClass = $gradients[$color] ?? 'stat-card-1';
@endphp

<div class="col-12 col-sm-6 col-md-3 mb-4 anim-fade-up">
    @php
        $sparklines = [
            'primary'   => 'M0,25 Q15,5 30,20 T60,10 T90,25 L100,20 L100,30 L0,30 Z',
            'secondary' => 'M0,10 Q20,30 40,15 T70,5 T90,25 L100,10 L100,30 L0,30 Z',
            'success'   => 'M0,20 Q10,5 25,25 T50,10 T80,20 L100,5 L100,30 L0,30 Z',
            'danger'    => 'M0,15 Q30,5 50,25 T75,10 T90,20 L100,15 L100,30 L0,30 Z',
            'warning'   => 'M0,15 Q30,5 50,25 T75,10 T90,20 L100,15 L100,30 L0,30 Z',
            'info'      => 'M0,10 Q20,30 40,15 T70,5 T90,25 L100,10 L100,30 L0,30 Z',
        ];
        $sparkPath = $sparklines[$color] ?? $sparklines['primary'];
    @endphp

    <a href="{{ route($route) }}" class="stat-card {{ $gradClass }} text-decoration-none" style="position: relative; overflow: hidden;">
        <div class="stat-card-icon">
            <i class="bi {{ $icon }}"></i>
        </div>
        <div class="stat-card-label">{{ $text }}</div>
        <div class="stat-card-value" data-counter="{{ $total }}">{{ $total }}</div>
        
        {{-- Sparkline Decorative SVG --}}
        <div class="stat-card-sparkline" style="position: absolute; bottom: 35px; right: 0; left: 0; height: 35px; opacity: 0.15; overflow: hidden; pointer-events: none;">
            <svg viewBox="0 0 100 30" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                <path d="{{ $sparkPath }}" fill="rgba(255,255,255,0.4)" stroke="rgba(255,255,255,0.8)" stroke-width="1.5" />
            </svg>
        </div>

        <div class="stat-card-link" style="position: relative; z-index: 2;">
            Lihat Detail <i class="bi bi-arrow-right"></i>
        </div>
    </a>
</div>
