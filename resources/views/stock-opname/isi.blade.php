<x-main-layout titlePage="Isi Stok Fisik">
    <x-slot name="header">Isi Stok Fisik — {{ $stockOpname->nama_opname }}</x-slot>

    <div class="alert alert-warning mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Perhatian Petugas:</strong> Isi jumlah barang yang <strong>benar-benar ada secara fisik</strong>
        di lapangan/gudang. Jika ada selisih, wajib isi kolom Catatan/Alasan.
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-clipboard-check text-warning"></i>
            <h5 class="mb-0">Form Pengecekan Fisik Barang</h5>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('stock-opname.simpan-isi', $stockOpname) }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Lokasi</th>
                                <th class="text-center" style="width:110px">Stok Sistem</th>
                                <th class="text-center" style="width:140px">
                                    Stok Fisik <span class="text-danger">*</span>
                                    <div class="small text-muted fw-normal">(hasil hitung lapangan)</div>
                                </th>
                                <th style="width:220px">Catatan / Alasan Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockOpname->details as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><code>{{ $detail->barang->kode_barang }}</code></td>
                                    <td>{{ $detail->barang->nama_barang }}</td>
                                    <td>{{ $detail->barang->lokasi->nama_lokasi ?? '-' }}</td>
                                    <td class="text-center fw-semibold">
                                        {{ $detail->stok_sistem }} {{ $detail->barang->satuan }}
                                    </td>
                                    <td>
                                        <input type="number"
                                            name="stok_fisik[{{ $detail->barang_id }}]"
                                            class="form-control form-control-sm text-center"
                                            value="{{ old('stok_fisik.'.$detail->barang_id, $detail->stok_fisik ?? $detail->stok_sistem) }}"
                                            min="0" required>
                                    </td>
                                    <td>
                                        <input type="text"
                                            name="ket_detail[{{ $detail->barang_id }}]"
                                            class="form-control form-control-sm"
                                            value="{{ old('ket_detail.'.$detail->barang_id, $detail->keterangan) }}"
                                            placeholder="Wajib diisi jika ada selisih...">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i> Kirim Hasil Pengecekan ke Admin
                    </button>
                    <a href="{{ route('stock-opname.show', $stockOpname) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-main-layout>
