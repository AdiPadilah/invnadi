<x-main-layout titlePage="Stock Opname">
    <x-slot name="header">Stock Opname</x-slot>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clipboard-check text-primary"></i>
                <h5 class="mb-0">Daftar Stock Opname</h5>
            </div>
            @role('admin')
                <a href="{{ route('stock-opname.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Buat Opname Baru
                </a>
            @endrole
        </div>
        <div class="card-body p-0">
            @if($opnames->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-clipboard fs-1"></i>
                    <p class="mt-2">Belum ada data stock opname.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Opname</th>
                                <th>Tanggal</th>
                                <th>Dibuat Oleh</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($opnames as $index => $opname)
                                <tr>
                                    <td>{{ $opnames->firstItem() + $index }}</td>
                                    <td><code>{{ $opname->kode_opname }}</code></td>
                                    <td>{{ $opname->nama_opname }}</td>
                                    <td>{{ $opname->tanggal_opname->format('d/m/Y') }}</td>
                                    <td>{{ $opname->dibuatOleh->name ?? '-' }}</td>
                                    <td>
                                        @if($opname->status === 'selesai')
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('stock-opname.show', $opname) }}"
                                                class="btn btn-sm btn-info text-white" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @role('admin')
                                                @if($opname->status === 'draft')
                                                    <form action="{{ route('stock-opname.destroy', $opname) }}" method="POST"
                                                        onsubmit="return confirm('Hapus opname ini?')">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endrole
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $opnames->links() }}</div>
            @endif
        </div>
    </div>
</x-main-layout>
