<x-main-layout titlePage="{{ __('Dashboard') }}">
    <x-slot name="header">Dashboard</x-slot>

    {{-- Welcome Banner --}}
    <div class="dashboard-welcome anim-fade-up">
        <div class="dashboard-welcome-title">
            👋 Selamat datang, {{ Auth::user()->name }}!
        </div>
        <div class="dashboard-welcome-sub">
            {{ now()->translatedFormat('l, d F Y') }} &mdash; Berikut ringkasan inventaris hari ini.
        </div>
    </div>

    {{-- Alert Stok Kritis --}}
    @if($stokKritis->isNotEmpty())
        <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
                <div>
                    <strong>⚠️ Peringatan Stok Kritis!</strong>
                    {{ $stokKritis->count() }} barang memiliki stok di bawah batas minimum:
                    <ul class="mb-0 mt-1">
                        @foreach($stokKritis as $item)
                            <li>
                                <a href="{{ route('barang.show', $item->id) }}" class="alert-link fw-semibold">
                                    {{ $item->nama_barang }}
                                </a>
                                — Stok: <strong>{{ $item->jumlah }}</strong> / Min: {{ $item->stok_minimum }}
                                {{ $item->satuan }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Stat Cards --}}
    @include('dashboard-partials.list-kartu-total')

    {{-- Detail Cards --}}
    <div class="row mt-2 g-4">
        {{-- Kondisi Barang --}}
        <div class="col-12 col-md-7 reveal">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-fill text-primary"></i>
                    <h5>Kondisi Barang</h5>
                </div>
                <div class="card-body">
                    @include('dashboard-partials.list-kondisi-barang')
                </div>
            </div>
        </div>

        {{-- Barang Terbaru --}}
        <div class="col-12 col-md-5 reveal" style="transition-delay:0.15s;">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-clock-fill text-warning"></i>
                    <h5>5 Barang Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    @include('dashboard-partials.list-barang-terbaru')
                </div>
            </div>
        </div>
    </div>

</x-main-layout>

