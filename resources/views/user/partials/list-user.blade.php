<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($user as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                    @foreach ($item->getRoleNames() as $role)
                        <span class="badge bg-primary">{{ $role }}</span>
                    @endforeach
                </td>
                <td>
                    <div class="d-flex gap-1 align-items-center">
                        <!-- Tombol Edit menggunakan komponen asli bawaan -->
                        <x-tombol-aksi href="{{ route('user.edit', $item->id) }}" type="edit" />
                        
                        <!-- Tombol Delete menggunakan button khusus agar memicu Pop-Up Modal Konfirmasi -->
                        <button type="button" data-url="{{ route('user.destroy', $item->id) }}" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    <div class="alert alert-danger mb-0">
                        Data user belum tersedia.
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
