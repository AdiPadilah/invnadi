<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventaris') }} — Login</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Login Page Animations ── */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideRight {
            from { opacity: 0; transform: translateX(-24px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes floatOrb {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-18px) scale(1.04); }
        }
        @keyframes checkPop {
            0%   { transform: scale(0.5); opacity: 0; }
            70%  { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Orbs decoratifs */
        .auth-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
            opacity: 0;
        }
        .auth-orb-1 {
            width: 280px; height: 280px;
            background: rgba(99, 102, 241, 0.35);
            top: -60px; left: -80px;
            animation: fadeIn 1.2s ease 0.2s forwards, floatOrb 7s ease-in-out 1.4s infinite;
        }
        .auth-orb-2 {
            width: 220px; height: 220px;
            background: rgba(6, 182, 212, 0.2);
            bottom: 40px; right: -60px;
            animation: fadeIn 1.2s ease 0.5s forwards, floatOrb 9s ease-in-out 1.8s infinite reverse;
        }
        .auth-orb-3 {
            width: 140px; height: 140px;
            background: rgba(167, 243, 208, 0.15);
            bottom: 160px; left: 60px;
            animation: fadeIn 1.2s ease 0.8s forwards, floatOrb 11s ease-in-out 2s infinite;
        }

        /* Left panel items */
        .auth-logo-anim {
            opacity: 0;
            animation: fadeSlideRight 0.7s ease 0.15s forwards;
        }
        .auth-title-anim {
            opacity: 0;
            animation: fadeSlideUp 0.7s ease 0.35s forwards;
        }
        .auth-sub-anim {
            opacity: 0;
            animation: fadeSlideUp 0.7s ease 0.55s forwards;
        }
        .auth-feat-1 {
            opacity: 0;
            animation: fadeSlideRight 0.55s ease 0.75s forwards;
        }
        .auth-feat-2 {
            opacity: 0;
            animation: fadeSlideRight 0.55s ease 0.95s forwards;
        }
        .auth-feat-3 {
            opacity: 0;
            animation: fadeSlideRight 0.55s ease 1.15s forwards;
        }
        .auth-feature-icon {
            animation: none !important;
            transition: transform 0.25s ease;
        }
        .auth-feature-item:hover .auth-feature-icon {
            transform: scale(1.2) rotate(-5deg);
        }

        /* Right panel (form side) */
        .auth-form-anim {
            opacity: 0;
            animation: fadeSlideUp 0.75s ease 0.3s forwards;
        }

        /* Shimmer line under logo */
        .auth-logo-line {
            height: 2px;
            width: 0;
            background: linear-gradient(90deg, #a5f3fc, #818cf8, transparent);
            border-radius: 2px;
            margin-top: 6px;
            animation: expandLine 0.8s ease 0.9s forwards;
        }
        @keyframes expandLine {
            to { width: 100%; }
        }

        /* Typing cursor on title */
        .auth-cursor {
            display: inline-block;
            width: 3px;
            height: 1em;
            background: #a5f3fc;
            margin-left: 3px;
            vertical-align: middle;
            border-radius: 2px;
            animation: blink 1s step-end infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0; }
        }
    </style>
</head>
<body>

<div class="auth-shell">
    {{-- ===== LEFT PANEL ===== --}}
    <div class="auth-panel-left" style="position:relative; overflow:hidden;">

        {{-- Canvas Bokeh Glow Bubble Background --}}
        <canvas id="loginCanvas" style="position:absolute;inset:0;width:100%;height:100%;z-index:0;opacity:0.35;pointer-events:none;"></canvas>

        {{-- Animated orbs --}}
        <div class="auth-orb auth-orb-1"></div>
        <div class="auth-orb auth-orb-2"></div>
        <div class="auth-orb auth-orb-3"></div>

        {{-- Logo --}}
        <div class="auth-logo auth-logo-anim">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:40px;height:40px;border-radius:10px;overflow:hidden;border:2px solid rgba(255,255,255,0.25);flex-shrink:0;">
                    <img src="{{ asset('images/logo-default.jpg') }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                <span style="font-size:1.1rem;font-weight:800;color:#fff;letter-spacing:-0.02em;">{{ config('app.name') }}</span>
            </div>
            <div class="auth-logo-line"></div>
        </div>

        {{-- Title --}}
        <h2 class="auth-left-title auth-title-anim">
            Kelola inventaris<br>
            lebih <span style="color:#a5f3fc;">cerdas</span> &amp; efisien<span class="auth-cursor"></span>
        </h2>

        {{-- Subtitle --}}
        <p class="auth-left-subtitle auth-sub-anim">
            Platform inventaris barang modern untuk instansi Anda. Pantau stok, kondisi, dan lokasi aset secara real-time.
        </p>

        {{-- Feature list --}}
        <div class="auth-left-features">
            <div class="auth-feature-item auth-feat-1">
                <div class="auth-feature-icon"><i class="bi bi-check-lg"></i></div>
                Manajemen barang lengkap &amp; terstruktur
            </div>
            <div class="auth-feature-item auth-feat-2">
                <div class="auth-feature-icon"><i class="bi bi-check-lg"></i></div>
                Laporan real-time dengan satu klik
            </div>
            <div class="auth-feature-item auth-feat-3">
                <div class="auth-feature-icon"><i class="bi bi-check-lg"></i></div>
                Multi-user dengan kontrol akses
            </div>
        </div>
    </div>

    {{-- ===== RIGHT PANEL (Form) ===== --}}
    <div class="auth-panel-right">
        <div class="auth-form-box auth-form-anim">
            {{ $slot }}
        </div>
    </div>
</div>

<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
(function() {
    const canvas = document.getElementById('loginCanvas');
    const ctx = canvas.getContext('2d');
    let W, H, particles = [];
    const COUNT = 35; // Jumlah gelembung cahaya
    const COLORS = [
        'rgba(165, 243, 252, ',  // Cyan
        'rgba(129, 140, 248, ',  // Indigo
        'rgba(196, 181, 253, ',  // Purple
        'rgba(255, 255, 255, '   // White
    ];

    function resize() {
        if (!canvas) return;
        W = canvas.width = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }

    function rand(min, max) {
        return Math.random() * (max - min) + min;
    }

    function Bubble() {
        this.x = rand(0, W);
        this.y = rand(H, H + 100);
        this.vx = rand(-0.15, 0.15);
        this.vy = rand(-0.2, -0.7); // Bergerak lambat ke atas
        this.r = rand(12, 45); // Ukuran gelembung glow besar-kecil
        this.alpha = rand(0.04, 0.22);
        this.maxAlpha = this.alpha;
        this.c = COLORS[Math.floor(Math.random() * COLORS.length)];
        this.pulseSpeed = rand(0.001, 0.005);
        this.pulseDir = 1;
    }

    Bubble.prototype.update = function() {
        this.x += this.vx;
        this.y += this.vy;
        
        // Efek kedip redup-terang yang halus
        this.alpha += this.pulseSpeed * this.pulseDir;
        if (this.alpha > this.maxAlpha || this.alpha < 0.01) {
            this.pulseDir *= -1;
        }

        // Reset gelembung jika melayang keluar layar atas
        if (this.y < -this.r || this.x < -this.r || this.x > W + this.r) {
            this.x = rand(0, W);
            this.y = H + rand(10, 50);
            this.vy = rand(-0.2, -0.7);
            this.alpha = rand(0.04, 0.22);
            this.maxAlpha = this.alpha;
        }
    };

    Bubble.prototype.draw = function() {
        ctx.beginPath();
        // Membuat gradasi radial blur agar gelembung berpendar halus
        const radGrd = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.r);
        radGrd.addColorStop(0, this.c + this.alpha + ')');
        radGrd.addColorStop(0.5, this.c + (this.alpha * 0.35) + ')');
        radGrd.addColorStop(1, 'rgba(0,0,0,0)');
        
        ctx.fillStyle = radGrd;
        ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
        ctx.fill();
    };

    function init() {
        particles = [];
        for (let i = 0; i < COUNT; i++) {
            const b = new Bubble();
            b.y = rand(0, H); // Sebar acak saat pertama dimuat
            particles.push(b);
        }
    }

    function animate() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => {
            p.update();
            p.draw();
        });
        requestAnimationFrame(animate);
    }

    window.addEventListener('resize', () => {
        resize();
        init();
    });
    resize();
    init();
    animate();
})();
</script>
</body>
</html>
