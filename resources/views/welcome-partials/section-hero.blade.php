<section class="hero-section">
    {{-- Canvas Particle Network Background --}}
    <canvas id="heroCanvas" style="position:absolute;inset:0;width:100%;height:100%;z-index:0;opacity:0.7;"></canvas>
    <div class="hero-video-overlay" style="z-index:1;"></div>


    <div class="container position-relative" style="z-index: 3;">
        <div class="row align-items-center gy-5">

            {{-- Left: Text Content --}}
            <div class="col-lg-6">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Sistem Inventaris Modern
                </div>

                <h1 class="hero-title">
                    Kelola Aset Lebih
                    <span>Cerdas &amp; Efisien</span>
                </h1>

                <p class="hero-subtitle">
                    Platform inventaris barang terpadu untuk instansi Anda. Pantau stok, kondisi, dan lokasi aset secara akurat — kapan saja, di mana saja.
                </p>

                <div class="hero-cta-group">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hero-btn-primary">
                            <i class="bi bi-grid-1x2-fill"></i>
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hero-btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Mulai Sekarang
                        </a>
                        <a href="#fitur" class="hero-btn-secondary">
                            <i class="bi bi-play-circle"></i>
                            Pelajari Fitur
                        </a>
                    @endauth
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-value">100%</div>
                        <div class="hero-stat-label">Berbasis Web</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">Real-time</div>
                        <div class="hero-stat-label">Data Terkini</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">Multi</div>
                        <div class="hero-stat-label">Akses User</div>
                    </div>
                </div>
            </div>

            {{-- Right: Interactive Parallax Illustration --}}
            <div class="col-lg-6 text-center">
                <div class="hero-illustration" id="heroIllustration" style="cursor:default; perspective:800px;">
                    <div id="heroTiltInner" style="transform-style:preserve-3d; transition:transform 0.1s ease; display:inline-block; width:100%;">
                        <svg id="heroSVG" viewBox="0 0 480 360" xmlns="http://www.w3.org/2000/svg" style="max-width:100%;filter:drop-shadow(0 30px 60px rgba(0,0,0,0.3));">

                            <!-- Layer 0: Background panel (static) -->
                            <rect x="40" y="40" width="400" height="280" rx="20" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.12)" stroke-width="1"/>
                            <!-- Header bar -->
                            <rect x="40" y="40" width="400" height="52" rx="20" fill="rgba(255,255,255,0.1)"/>
                            <rect x="40" y="72" width="400" height="20" fill="rgba(255,255,255,0.1)"/>

                            <!-- Dots (subtle color on hover via CSS) -->
                            <circle class="dot-red"   cx="72"  cy="66" r="6" fill="#ff6058"><title>Tutup</title></circle>
                            <circle class="dot-yel"   cx="92"  cy="66" r="6" fill="#ffbd2e"><title>Minimize</title></circle>
                            <circle class="dot-grn"   cx="112" cy="66" r="6" fill="#28ca42"><title>Perbesar</title></circle>

                            <!-- Title text -->
                            <rect x="140" y="60" width="120" height="10" rx="5" fill="rgba(255,255,255,0.3)"/>

                            <!-- Layer 1: Stat Cards (depth 1 — moves slightly) -->
                            <g id="layerCards">
                                <rect x="60"  y="110" width="90" height="70" rx="12" fill="rgba(79,70,229,0.55)"   stroke="rgba(165,180,252,0.3)" stroke-width="1"/>
                                <rect x="165" y="110" width="90" height="70" rx="12" fill="rgba(6,182,212,0.55)"   stroke="rgba(165,243,252,0.3)" stroke-width="1"/>
                                <rect x="270" y="110" width="90" height="70" rx="12" fill="rgba(16,185,129,0.55)"  stroke="rgba(167,243,208,0.3)" stroke-width="1"/>
                                <rect x="375" y="110" width="45" height="70" rx="12" fill="rgba(245,158,11,0.4)"   stroke="rgba(253,230,138,0.3)" stroke-width="1"/>

                                <rect x="72"  y="128" width="35" height="8"  rx="4" fill="rgba(255,255,255,0.6)"/>
                                <rect x="72"  y="142" width="55" height="16" rx="4" fill="rgba(255,255,255,0.9)"/>
                                <rect x="72"  y="164" width="40" height="7"  rx="3" fill="rgba(255,255,255,0.35)"/>
                                <rect x="177" y="128" width="35" height="8"  rx="4" fill="rgba(255,255,255,0.6)"/>
                                <rect x="177" y="142" width="55" height="16" rx="4" fill="rgba(255,255,255,0.9)"/>
                                <rect x="177" y="164" width="40" height="7"  rx="3" fill="rgba(255,255,255,0.35)"/>
                                <rect x="282" y="128" width="35" height="8"  rx="4" fill="rgba(255,255,255,0.6)"/>
                                <rect x="282" y="142" width="55" height="16" rx="4" fill="rgba(255,255,255,0.9)"/>
                                <rect x="282" y="164" width="40" height="7"  rx="3" fill="rgba(255,255,255,0.35)"/>
                            </g>

                            <!-- Layer 2: Table rows -->
                            <g id="layerTable">
                                <rect x="60" y="198" width="360" height="18" rx="4" fill="rgba(255,255,255,0.12)"/>
                                <rect x="60" y="222" width="360" height="14" rx="4" fill="rgba(255,255,255,0.06)"/>
                                <rect x="60" y="242" width="360" height="14" rx="4" fill="rgba(255,255,255,0.04)"/>
                                <rect x="60" y="262" width="360" height="14" rx="4" fill="rgba(255,255,255,0.06)"/>
                                <rect x="60" y="282" width="200" height="14" rx="4" fill="rgba(255,255,255,0.04)"/>
                                <rect x="350" y="224" width="48" height="10" rx="5" fill="rgba(16,185,129,0.6)"/>
                                <rect x="350" y="244" width="48" height="10" rx="5" fill="rgba(245,158,11,0.6)"/>
                                <rect x="350" y="264" width="48" height="10" rx="5" fill="rgba(16,185,129,0.6)"/>
                            </g>

                            <!-- Layer 3: Floating notification badge (moves most) -->
                            <g id="layerBadge">
                                <rect x="340" y="80" width="100" height="44" rx="10" fill="white" opacity="0.95"/>
                                <circle cx="357" cy="102" r="8" fill="rgba(16,185,129,0.2)"/>
                                <circle cx="357" cy="102" r="4" fill="#10b981"/>
                                <rect x="372" y="95"  width="55" height="7" rx="3" fill="#0f172a" opacity="0.7"/>
                                <rect x="372" y="107" width="40" height="6" rx="3" fill="#64748b" opacity="0.5"/>
                            </g>

                        </svg>
                    </div>
                </div>

                <script>
                (function() {
                    const wrap  = document.getElementById('heroIllustration');
                    const inner = document.getElementById('heroTiltInner');
                    const badge = document.getElementById('layerBadge');
                    const cards = document.getElementById('layerCards');
                    const table = document.getElementById('layerTable');

                    let targetRX = 0, targetRY = 0;
                    let currentRX = 0, currentRY = 0;
                    let badgeX = 0, badgeY = 0, cardsX = 0, cardsY = 0;
                    let rafId;

                    wrap.addEventListener('mousemove', (e) => {
                        const rect   = wrap.getBoundingClientRect();
                        const cx     = rect.left + rect.width  / 2;
                        const cy     = rect.top  + rect.height / 2;
                        const dx     = (e.clientX - cx) / (rect.width  / 2);  // -1 to 1
                        const dy     = (e.clientY - cy) / (rect.height / 2);  // -1 to 1

                        targetRX = -dy * 14;   // tilt up/down  max 14deg
                        targetRY =  dx * 14;   // tilt left/right max 14deg

                        // Parallax offsets for each SVG layer (in SVG units)
                        cardsX =  dx * 6;
                        cardsY =  dy * 6;
                        badgeX =  dx * 18;
                        badgeY =  dy * 18;
                    });

                    wrap.addEventListener('mouseleave', () => {
                        targetRX = 0; targetRY = 0;
                        cardsX = 0;  cardsY = 0;
                        badgeX = 0;  badgeY = 0;
                    });

                    function animate() {
                        // Smooth lerp
                        currentRX += (targetRX - currentRX) * 0.1;
                        currentRY += (targetRY - currentRY) * 0.1;

                        inner.style.transform = `rotateX(${currentRX}deg) rotateY(${currentRY}deg)`;

                        // Move SVG layer groups via translate
                        cards.setAttribute('transform', `translate(${cardsX.toFixed(2)},${cardsY.toFixed(2)})`);
                        badge.setAttribute('transform', `translate(${badgeX.toFixed(2)},${badgeY.toFixed(2)})`);

                        rafId = requestAnimationFrame(animate);
                    }
                    animate();
                })();
                </script>
            </div>


        </div>
    </div>
</section>

<script>
(function() {
    const canvas = document.getElementById('heroCanvas');
    const ctx    = canvas.getContext('2d');

    let W, H, particles = [], animId;
    const COUNT   = 90;
    const MAX_D   = 140;   // max connection distance
    const COLORS  = ['rgba(165,243,252,', 'rgba(129,140,248,', 'rgba(196,181,253,', 'rgba(103,232,249,'];

    function resize() {
        W = canvas.width  = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }

    function rand(min, max) { return Math.random() * (max - min) + min; }

    function Particle() {
        this.x  = rand(0, W);
        this.y  = rand(0, H);
        this.vx = rand(-0.4, 0.4);
        this.vy = rand(-0.4, 0.4);
        this.r  = rand(1.5, 3.5);
        this.c  = COLORS[Math.floor(Math.random() * COLORS.length)];
    }

    function init() {
        particles = [];
        for (let i = 0; i < COUNT; i++) particles.push(new Particle());
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);

        // Update positions
        particles.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0 || p.x > W) p.vx *= -1;
            if (p.y < 0 || p.y > H) p.vy *= -1;
        });

        // Draw connections
        for (let i = 0; i < COUNT; i++) {
            for (let j = i + 1; j < COUNT; j++) {
                const dx   = particles[i].x - particles[j].x;
                const dy   = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < MAX_D) {
                    const alpha = (1 - dist / MAX_D) * 0.55;
                    ctx.beginPath();
                    ctx.strokeStyle = particles[i].c + alpha + ')';
                    ctx.lineWidth   = 0.8;
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                }
            }
        }

        // Draw particles
        particles.forEach(p => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.c + '0.9)';
            ctx.fill();
        });

        animId = requestAnimationFrame(draw);
    }

    window.addEventListener('resize', () => { resize(); init(); });
    resize();
    init();
    draw();
})();
</script>
