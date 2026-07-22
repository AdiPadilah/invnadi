<x-main-layout titlePage="Buat Sesi Stock Opname">
    <x-slot name="header">Buat Sesi Stock Opname</x-slot>

    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-clipboard-plus text-primary"></i>
            <h5 class="mb-0">Form Sesi Opname Baru</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Cara Kerja:</strong> Admin membuat sesi opname (isi info di bawah). Setelah disimpan,
                sistem otomatis menyiapkan daftar semua barang. Petugas kemudian membuka sesi ini dan
                mengisi jumlah stok fisik hasil pengecekan di lapangan.
            </div>

            <form action="{{ route('stock-opname.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Opname</label>
                        <input type="text" name="kode_opname"
                            class="form-control @error('kode_opname') is-invalid @enderror"
                            value="{{ old('kode_opname', $kodeOpname) }}" required>
                        @error('kode_opname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Nama / Keterangan Sesi</label>
                        <input type="text" name="nama_opname"
                            class="form-control @error('nama_opname') is-invalid @enderror"
                            value="{{ old('nama_opname', 'Stock Opname ' . now()->translatedFormat('F Y')) }}" required>
                        @error('nama_opname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Opname</label>
                        <input type="date" name="tanggal_opname"
                            class="form-control @error('tanggal_opname') is-invalid @enderror"
                            value="{{ old('tanggal_opname', date('Y-m-d')) }}" required>
                        @error('tanggal_opname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan Admin (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2"
                        placeholder="Contoh: Pengecekan rutin akhir bulan Juli 2026...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i> Buat Sesi & Tugaskan ke Petugas
                    </button>
                    <a href="{{ route('stock-opname.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-main-layout>
