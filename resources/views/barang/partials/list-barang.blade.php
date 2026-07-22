<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($barang as $index => $row)
            <tr>
                <td>{{ $barang->firstItem() + $index }}</td>
                <td>{{ $row->kode_barang }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td>{{ $row->kategori->nama_kategori }}</td>
                <td>{{ $row->lokasi->nama_lokasi }}</td>
                <td>{{ $row->jumlah }} {{ $row->satuan }}</td>
                <td>
                    @php
                        $badgeClass = 'bg-success';
                        if ($row->kondisi == 'Rusak Ringan') {
                            $badgeClass = 'bg-warning';
                        } elseif ($row->kondisi == 'Rusak Berat') {
                            $badgeClass = 'bg-danger';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $row->kondisi }}</span>
                </td>
                <td>
                    <form id="form-delete-{{ $row->id }}"
                          action="{{ route('barang.destroy', $row->id) }}" method="post"
                          class="d-flex gap-1 align-items-center">
                        @csrf
                        @method('delete')
                        <x-tombol-aksi href="{{ route('barang.show', $row->id) }}" type="show" />
                        <x-tombol-aksi href="{{ route('barang.edit', $row->id) }}" type="edit" />
                        @role('admin')
                            <x-tombol-aksi href="{{ route('barang.destroy', $row->id) }}" type="delete" />
                        @endrole
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">
                    <div class="alert alert-danger">
                        Data barang belum tersedia.
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
