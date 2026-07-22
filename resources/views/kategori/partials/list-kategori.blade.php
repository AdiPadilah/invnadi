<table class="table">
    <thead>
        <tr>
            <th style="width: 10%">No</th>
            <th>Nama Kategori</th>
            <!-- Judul kolom Aksi hanya muncul untuk Admin -->
            @can('manage kategori')
                <th style="width: 20%">Aksi</th>
            @endcan
        </tr>
    </thead>
    <tbody>
        @forelse ($kategori as $index => $item)
            <tr>
                <td>{{ $kategori->firstItem() + $index }}</td>
                <td>{{ $item->nama_kategori }}</td>
                
                <!-- Membatasi Kolom Tombol Aksi -->
                @can('manage kategori')
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            <!-- Tombol Edit Kategori -->
                            <x-tombol-aksi href="{{ route('kategori.edit', $item->id) }}" type="edit" />
                            
                            <!-- Tombol Delete Kategori pemicu pop-up modal konfirmasi -->
                            <button type="button" data-url="{{ route('kategori.destroy', $item->id) }}" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->can('manage kategori') ? 3 : 2 }}" class="text-center">
                    <div class="alert alert-danger mb-0">
                        Data kategori belum tersedia.
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
