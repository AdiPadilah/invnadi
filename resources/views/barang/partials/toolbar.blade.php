<div class="table-toolbar">
    <div class="toolbar-actions">
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
        <a href="{{ route('barang.laporan') }}" class="btn btn-success" target="_blank">
            <i class="bi bi-printer-fill"></i> Cetak Laporan
        </a>
    </div>
    <div class="toolbar-search">
        <form action="{{ route('barang.index') }}" method="GET" class="mb-0">
            <div class="search-box">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama / kode barang..."
                       value="{{ request('search') }}"
                       style="min-width:240px; padding-left:36px !important;">
            </div>
        </form>
    </div>
</div>
