<div class="table-toolbar">
    <div class="toolbar-actions">
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Tambah User
        </a>
    </div>
    <div class="toolbar-search">
        <form action="{{ route('user.index') }}" method="GET" class="mb-0">
            <div class="search-box">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama / email..."
                       value="{{ request('search') }}"
                       style="min-width:220px; padding-left:36px !important;">
            </div>
        </form>
    </div>
</div>
