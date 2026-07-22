<div class="table-toolbar">
    <div class="toolbar-actions">
        @can('manage kategori')
            <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </a>
        @endcan
    </div>
    <div class="toolbar-search">
        <form action="{{ route('kategori.index') }}" method="GET" class="mb-0">
            <div class="search-box">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama kategori..."
                       value="{{ request('search') }}"
                       style="min-width:220px; padding-left:36px !important;">
            </div>
        </form>
    </div>
</div>
