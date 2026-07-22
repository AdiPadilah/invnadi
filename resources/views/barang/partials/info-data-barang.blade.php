@php
    $badgeBg = 'rgba(16, 185, 129, 0.08)';
    $badgeBorder = 'rgba(16, 185, 129, 0.2)';
    $badgeText = '#10b981';
    $badgeIcon = 'bi-check-circle-fill';

    if ($barang->kondisi == 'Rusak Ringan') {
        $badgeBg = 'rgba(245, 158, 11, 0.08)';
        $badgeBorder = 'rgba(245, 158, 11, 0.2)';
        $badgeText = '#d97706';
        $badgeIcon = 'bi-exclamation-triangle-fill';
    } elseif ($barang->kondisi == 'Rusak Berat') {
        $badgeBg = 'rgba(239, 68, 68, 0.08)';
        $badgeBorder = 'rgba(239, 68, 68, 0.2)';
        $badgeText = '#ef4444';
        $badgeIcon = 'bi-x-circle-fill';
    }
@endphp

<!-- Stat Boxes Row -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Kode -->
    <div class="col-sm-4">
        <div class="p-3 rounded-4" style="background:#f8fafc; border:1px solid #e2e8f0;">
            <div class="small fw-600 text-muted mb-1" style="font-size:0.75rem;">KODE ASET</div>
            <h5 class="mb-0 fw-700 text-slate-800" style="font-family:'Plus Jakarta Sans'; font-size:1.05rem;">{{ $barang->kode_barang }}</h5>
        </div>
    </div>
    <!-- Stat 2: Jumlah -->
    <div class="col-sm-4">
        <div class="p-3 rounded-4" style="background:#f8fafc; border:1px solid #e2e8f0;">
            <div class="small fw-600 text-muted mb-1" style="font-size:0.75rem;">STOK TERSEDIA (MIN: {{ $barang->stok_minimum ?? 0 }})</div>
            <h5 class="mb-0 fw-700 {{ ($barang->stok_minimum > 0 && $barang->jumlah <= $barang->stok_minimum) ? 'text-danger' : 'text-primary' }}" style="font-family:'Plus Jakarta Sans'; font-size:1.05rem;">
                {{ $barang->jumlah }} {{ $barang->satuan }}
                @if($barang->stok_minimum > 0 && $barang->jumlah <= $barang->stok_minimum)
                    <span class="badge bg-danger ms-1" style="font-size:0.65rem;">Kritis</span>
                @endif
            </h5>
        </div>
    </div>
    <!-- Stat 3: Kondisi -->
    <div class="col-sm-4">
        <div class="p-3 rounded-4" style="background: {{ $badgeBg }}; border:1px solid {{ $badgeBorder }};">
            <div class="small fw-600 mb-1" style="font-size:0.75rem; color: {{ $badgeText }};">KONDISI ASET</div>
            <h5 class="mb-0 fw-700 d-flex align-items-center gap-1.5" style="font-family:'Plus Jakarta Sans'; font-size:1.05rem; color: {{ $badgeText }};">
                <i class="bi {{ $badgeIcon }}" style="font-size:0.95rem;"></i>
                {{ $barang->kondisi }}
            </h5>
        </div>
    </div>
</div>

<!-- Info Grid List -->
<div class="p-4 rounded-4" style="background:#fff; border:1px solid #f1f5f9;">
    <div class="row g-4">
        <!-- Nama Barang -->
        <div class="col-12 pb-3 mb-2" style="border-bottom:1px dashed #e2e8f0;">
            <span class="text-xs text-muted fw-600 text-uppercase tracking-wider" style="font-size:0.7rem; letter-spacing:0.05em;">Nama Barang</span>
            <h4 class="mb-0 mt-1 fw-800 text-slate-800" style="font-size:1.35rem; letter-spacing:-0.02em;">{{ $barang->nama_barang }}</h4>
        </div>

        <!-- Kategori -->
        <div class="col-md-6 d-flex align-items-start gap-3">
            <div class="p-2.5 rounded-3 bg-primary-soft text-primary d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:rgba(79,70,229,0.08); flex-shrink:0;">
                <i class="bi bi-tag-fill" style="font-size:1.1rem;"></i>
            </div>
            <div>
                <span class="text-xs text-muted fw-600 text-uppercase" style="font-size:0.7rem;">Kategori</span>
                <div class="fw-700 text-slate-700 mt-0.5" style="font-size:0.9rem;">{{ $barang->kategori?->nama_kategori ?? 'Tanpa Kategori' }}</div>
            </div>
        </div>

        <!-- Lokasi -->
        <div class="col-md-6 d-flex align-items-start gap-3">
            <div class="p-2.5 rounded-3 bg-success-soft text-success d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:rgba(16,185,129,0.08); flex-shrink:0; color:#10b981 !important;">
                <i class="bi bi-geo-alt-fill" style="font-size:1.1rem; color:#10b981;"></i>
            </div>
            <div>
                <span class="text-xs text-muted fw-600 text-uppercase" style="font-size:0.7rem;">Lokasi Penempatan</span>
                <div class="fw-700 text-slate-700 mt-0.5" style="font-size:0.9rem;">{{ $barang->lokasi?->nama_lokasi ?? 'Belum Ditentukan' }}</div>
            </div>
        </div>

        <!-- Tanggal Pengadaan -->
        <div class="col-md-6 d-flex align-items-start gap-3">
            <div class="p-2.5 rounded-3 bg-warning-soft text-warning d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:rgba(245,158,11,0.08); flex-shrink:0; color:#d97706 !important;">
                <i class="bi bi-calendar3" style="font-size:1.1rem; color:#d97706;"></i>
            </div>
            <div>
                <span class="text-xs text-muted fw-600 text-uppercase" style="font-size:0.7rem;">Tanggal Pengadaan</span>
                <div class="fw-700 text-slate-700 mt-0.5" style="font-size:0.9rem;">{{ \Carbon\Carbon::parse($barang->tanggal_pengadaan)->translatedFormat('d F Y') }}</div>
            </div>
        </div>

        <!-- Terakhir Diperbarui -->
        <div class="col-md-6 d-flex align-items-start gap-3">
            <div class="p-2.5 rounded-3 bg-info-soft text-info d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:rgba(6,182,212,0.08); flex-shrink:0; color:#0891b2 !important;">
                <i class="bi bi-clock-history" style="font-size:1.1rem; color:#0891b2;"></i>
            </div>
            <div>
                <span class="text-xs text-muted fw-600 text-uppercase" style="font-size:0.7rem;">Terakhir Diperbarui</span>
                <div class="fw-700 text-slate-700 mt-0.5" style="font-size:0.9rem;">{{ $barang->updated_at->translatedFormat('d F Y, H:i') }} WIB</div>
            </div>
        </div>
    </div>
</div>
