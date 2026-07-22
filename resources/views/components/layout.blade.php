<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($titlePage) ? $titlePage . ' — ' : '' }}{{ config('app.name', 'Inventaris') }}</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="app-shell">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="app-sidebar" id="appSidebar">

        {{-- Brand --}}
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <div class="sidebar-brand-logo" style="background:transparent; padding:0; overflow:hidden;">
                <img src="{{ asset('images/logo-default.jpg') }}" alt="Logo" style="width:36px;height:36px;object-fit:cover;border-radius:10px;display:block;">
            </div>
            <div class="sidebar-brand-text">
                <span class="sidebar-brand-name">{{ config('app.name', 'Inventaris') }}</span>
                <span class="sidebar-brand-sub">Management System</span>
            </div>
        </a>

        {{-- Navigation --}}
        <nav class="sidebar-nav">
            <span class="sidebar-nav-label">Menu Utama</span>

            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-grid-1x2-fill"></i>
                </div>
                Dashboard
            </a>

            <a href="{{ route('barang.index') }}" class="sidebar-nav-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                Barang
            </a>

            <a href="{{ route('kategori.index') }}" class="sidebar-nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-tags-fill"></i>
                </div>
                Kategori
            </a>

            <a href="{{ route('lokasi.index') }}" class="sidebar-nav-item {{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                Lokasi
            </a>

            <a href="{{ route('stock-opname.index') }}" class="sidebar-nav-item {{ request()->routeIs('stock-opname.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-clipboard-check-fill"></i>
                </div>
                Stock Opname
            </a>

            @role('admin')
            <span class="sidebar-nav-label">Admin</span>
            <a href="{{ route('user.index') }}" class="sidebar-nav-item {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                Pengguna
            </a>

            <a href="{{ route('activity-log.index') }}" class="sidebar-nav-item {{ request()->routeIs('activity-log.*') ? 'active' : '' }}">
                <div class="sidebar-nav-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                Activity Log
            </a>
            @endrole
        </nav>

    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="app-content">

        {{-- Top Bar --}}
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </button>
                @isset($header)
                    <h1 class="app-page-title">{{ $header }}</h1>
                @endisset
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-sm-inline-flex align-items-center gap-1.5" style="font-size:0.75rem; padding:6px 12px; border-radius:30px; background: rgba(16, 185, 129, 0.08); color: #0f766e; border: 1px solid rgba(16, 185, 129, 0.15); font-weight: 600;">
                    <span class="d-inline-block" style="width:6px; height:6px; background:#10b981; border-radius:50%; animation: pulse-green 2s infinite;"></span>
                    Online
                </span>

                {{-- User Profile Dropdown --}}
                @auth
                <div class="dropdown">
                    <div class="topbar-user-card d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; padding: 4px 8px; border-radius: 8px; transition: background 0.2s;">
                        <div class="topbar-avatar" style="width:36px; height:36px; border-radius:50%; overflow:hidden; border:2px solid #e2e8f0; flex-shrink:0;">
                            @if(Auth::user()?->hasRole('admin'))
                                <img src="{{ asset('images/avatar-admin.jpg') }}" alt="Avatar Admin" style="width:100%; height:100%; object-fit:cover; object-position:center 8%; image-rendering: -webkit-optimize-contrast; image-rendering: auto;">
                            @else
                                <img src="{{ asset('images/avatar-petugas.jpg') }}" alt="Avatar Petugas" style="width:100%; height:100%; object-fit:cover; object-position:center 12%; image-rendering: -webkit-optimize-contrast; image-rendering: auto;">
                            @endif
                        </div>
                        <div class="d-none d-md-block text-start">
                            <div class="fw-600" style="font-size:0.85rem; line-height:1.2; color:#334155; font-weight:600;">{{ Auth::user()?->name }}</div>
                            <div style="font-size:0.75rem; color:#64748b; font-weight:500;">{{ Auth::user()?->hasRole('admin') ? 'Admin' : 'Staff' }}</div>
                        </div>
                        <i class="bi bi-chevron-down" style="font-size:0.75rem; color:#64748b;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end mt-2" style="border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-radius: 8px;">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}" style="font-size:0.85rem; display:flex; align-items:center; gap:8px;">
                                <i class="bi bi-person-circle"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" style="font-size:0.85rem; display:flex; align-items:center; gap:8px;">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </a>
                @endauth
            </div>
        </header>

        {{-- Page Content --}}
        <main class="app-main">
            {{ $slot }}
        </main>

    </div>
</div>

{{-- Modal Hapus Global --}}
<x-modal-delete />

<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Sidebar toggle (mobile)
    function toggleSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('sidebar-open');
        overlay.classList.toggle('active');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('active');
    }

    // Delete modal handler
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            const deleteForm = deleteModal.querySelector('form');
            if (deleteForm) deleteForm.setAttribute('action', url);
        });
    }


</script>
</body>
</html>
