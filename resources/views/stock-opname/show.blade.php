<x-main-layout titlePage="Detail Stock Opname">
    <x-slot name="header">Detail Stock Opname</x-slot>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clipboard-data text-primary"></i>
                <h5 class="mb-0">{{ $stockOpname->nama_opname }}</h5>
                @if($stockOpname->status === 'selesai')
                    <span class="badge bg-success">✅ Selesai</span>
                @else
                    @php $belumDiisi = $stockOpname->details->whereNull('stok_fisik')->count(); @endphp
                    @if($belumDiisi > 0)
                        <span class="badge bg-warning text-dark">⏳ Menunggu Petugas ({{ $belumDiisi }} belum diisi)</span>
                    @else
                        <span class="badge bg-info text-dark">📋 Sudah Diisi — Menunggu Persetujuan Admin</span>
                    @endif
                @endif
            </div>
            <div class="d-flex gap-2">
                {{-- TOMBOL PETUGAS: Isi stok fisik --}}
                @role('petugas')
                    @if($stockOpname->status === 'draft')
                        <a href="{{ route('stock-opname.isi', $stockOpname) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square me-1"></i> Isi Stok Fisik
                        </a>
                    @endif
                @endrole

                {{-- TOMBOL ADMIN: Selesaikan --}}
                @role('admin')
                    @if($stockOpname->status === 'draft')
                        <form action="{{ route('stock-opname.selesai', $stockOpname) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menyetujui & memperbarui stok barang?')">
                            @csrf
                            <button class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle me-1"></i> Setujui & Update Stok
                            </button>
                        </form>
                    @endif
                @endrole

                <a href="{{ route('stock-opname.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="text-muted small">Kode Opname</label>
                    <div class="fw-semibold"><code>{{ $stockOpname->kode_opname }}</code></div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Tanggal Opname</label>
                    <div class="fw-semibold">{{ $stockOpname->tanggal_opname->format('d/m/Y') }}</div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Dibuat Oleh</label>
                    <div class="fw-semibold">{{ $stockOpname->dibuatOleh->name ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Keterangan</label>
                    <div class="fw-semibold">{{ $stockOpname->keterangan ?? '-' }}</div>
                </div>
            </div>

            {{-- Ringkasan --}}
            @php
                $totalBarang   = $stockOpname->details->count();
                $selisihPlus   = $stockOpname->details->where('selisih', '>', 0)->count();
                $selisihMinus  = $stockOpname->details->where('selisih', '<', 0)->count();
                $sesuai        = $stockOpname->details->where('selisih', 0)->count();
            @endphp
            <div class="row g-3 mt-1">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded border text-center bg-light">
                        <div class="fs-4 fw-bold text-primary">{{ $totalBarang }}</div>
                        <div class="small text-muted">Total Barang</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded border text-center bg-light">
                        <div class="fs-4 fw-bold text-success">{{ $sesuai }}</div>
                        <div class="small text-muted">Sesuai</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded border text-center bg-light">
                        <div class="fs-4 fw-bold text-danger">{{ $selisihMinus }}</div>
                        <div class="small text-muted">Kurang (−)</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded border text-center bg-light">
                        <div class="fs-4 fw-bold text-warning">{{ $selisihPlus }}</div>
                        <div class="small text-muted">Lebih (+)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-list-check text-primary"></i>
            <h5 class="mb-0">Hasil Pengecekan Barang</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th class="text-center">Stok Sistem</th>
                            <th class="text-center">Stok Fisik</th>
                            <th class="text-center">Selisih</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockOpname->details as $index => $detail)
                            <tr class="{{ $detail->selisih < 0 ? 'table-danger' : ($detail->selisih > 0 ? 'table-warning' : '') }}">
                                <td>{{ $index + 1 }}</td>
                                <td><code>{{ $detail->barang->kode_barang }}</code></td>
                                <td>{{ $detail->barang->nama_barang }}</td>
                                <td>{{ $detail->barang->lokasi->nama_lokasi ?? '-' }}</td>
                                <td class="text-center">{{ $detail->stok_sistem }}</td>
                                <td class="text-center fw-semibold">{{ $detail->stok_fisik ?? '-' }}</td>
                                <td class="text-center fw-bold">
                                    @if(is_null($detail->stok_fisik))
                                        <span class="text-muted">-</span>
                                    @elseif($detail->selisih > 0)
                                        <span class="text-warning">+{{ $detail->selisih }}</span>
                                    @elseif($detail->selisih < 0)
                                        <span class="text-danger">{{ $detail->selisih }}</span>
                                    @else
                                        <span class="text-success">0</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $detail->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-main-layout>
