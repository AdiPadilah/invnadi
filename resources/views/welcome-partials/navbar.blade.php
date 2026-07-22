<nav class="navbar landing-nav" id="landingNav">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="landing-brand" href="/">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,0.25);flex-shrink:0;">
                    <img src="{{ asset('images/logo-default.jpg') }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
                {{ config('app.name') }}
            </div>
        </a>

        <div class="d-flex align-items-center gap-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="btn btn-sm"
                       style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.25);border-radius:8px;font-weight:600;font-size:0.85rem;padding:8px 18px;backdrop-filter:blur(8px);">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-sm"
                       style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.25);border-radius:8px;font-weight:600;font-size:0.85rem;padding:8px 18px;backdrop-filter:blur(8px);">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </a>
                @endauth
            @endif
        </div>
    </div>
</nav>