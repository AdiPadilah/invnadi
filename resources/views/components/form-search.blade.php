<form action="" method="get">
    <div class="input-group">
        <input autocomplete="off" class="form-control" type="text" name="search"
               placeholder="Cari nama/kode barang..." value="{{ request('search') }}">
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>
