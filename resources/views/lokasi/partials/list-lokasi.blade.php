<table class="table">
    <thead>
        <tr>
            <th style="width: 10%">No</th>
            <th>Nama Lokasi</th>
            <!-- Judul kolom Aksi hanya muncul untuk Admin -->
            @can('manage lokasi')
                <th style="width: 20%">Aksi</th>
            @endcan
        </tr>
    </thead>
    <tbody>
        @forelse ($lokasi as $index => $item)
            <tr>
                <td>{{ $lokasi->firstItem() + $index }}</td>
                <td>{{ $item->nama_lokasi }}</td>
                
                <!-- Membatasi Kolom Tombol Aksi -->
                @can('manage lokasi')
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            <!-- Tombol Edit Lokasi -->
                            <x-tombol-aksi href="{{ route('lokasi.edit', $item->id) }}" type="edit" />
                            
                            <!-- Tombol Delete Lokasi pemicu pop-up modal konfirmasi -->
                            <button type="button" data-url="{{ route('lokasi.destroy', $item->id) }}" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->can('manage lokasi') ? 3 : 2 }}" class="text-center">
                    <div class="alert alert-danger mb-0">
                        Data lokasi belum tersedia.
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
