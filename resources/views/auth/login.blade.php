<x-guest-layout>
    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="auth-form-title">Selamat datang!</h2>
    <p class="auth-form-sub">Masuk ke akun Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="form-label">Alamat Email</label>
            <div class="input-icon-wrapper">
                <span class="input-icon"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required autofocus autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-1">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-icon-wrapper" style="position:relative;">
                <span class="input-icon"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    required autocomplete="current-password"
                    style="padding-left:40px !important; padding-right:44px !important;">
                <button type="button" id="togglePassword"
                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;padding:0;z-index:3;font-size:1rem;"
                    tabindex="-1">
                    <i class="bi bi-eye-slash" id="toggleIcon"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-1">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label" style="font-size:0.85rem;color:#64748b;">
                    Ingat saya
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="font-size:0.85rem;color:#4f46e5;font-weight:600;text-decoration:none;">
                    Lupa sandi?
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary w-100" style="padding:12px;font-size:0.95rem;border-radius:12px !important;">
            <i class="bi bi-box-arrow-in-right"></i>
            Masuk ke Akun
        </button>
    </form>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye-slash';
            }
        });
    </script>
</x-guest-layout>
