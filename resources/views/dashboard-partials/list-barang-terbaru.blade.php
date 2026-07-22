<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama Barang</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($barangTerbaru as $barang)
            <tr>
                <td style="color:#94a3b8; font-weight:700;">{{ $loop->iteration }}</td>
                <td>
                    <span class="fw-600" style="font-size:0.8rem;">{{ $barang->nama_barang }}</span>
                </td>
                <td>
                    <span style="font-size:0.75rem; color:#94a3b8;">
                        {{ date('d M Y', strtotime($barang->tanggal_pengadaan)) }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center py-5">
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                        <div class="empty-state-title">Belum ada data</div>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
