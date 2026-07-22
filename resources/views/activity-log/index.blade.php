<x-main-layout titlePage="Activity Log">
    <x-slot name="header">Riwayat Aktivitas</x-slot>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i>
                <h5 class="mb-0">Log Aktivitas Sistem</h5>
            </div>
            <form method="GET" action="{{ route('activity-log.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari aktivitas..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-primary">Cari</button>
                @if(request('search'))
                    <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            @if ($logs->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">Belum ada aktivitas tercatat.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">No</th>
                                <th>Aktivitas</th>
                                <th>Dilakukan Oleh</th>
                                <th>Modul</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $index => $log)
                                @php
                                    $desc = strtolower($log->description);
                                    $isBuat   = str_contains($desc, 'buat') || str_contains($desc, 'created') || str_contains($desc, 'tambah') || str_contains($desc, 'menambahkan');
                                    $isEdit   = str_contains($desc, 'edit') || str_contains($desc, 'updated') || str_contains($desc, 'ubah') || str_contains($desc, 'memperbarui');
                                    $isHapus  = str_contains($desc, 'hapus') || str_contains($desc, 'deleted') || str_contains($desc, 'menghapus');
                                    $isOpname = str_contains($desc, 'opname');

                                    $badgeClass = 'bg-secondary';
                                    $icon       = 'bi-activity';
                                    if ($isBuat)   { $badgeClass = 'bg-success'; $icon = 'bi-plus-circle-fill'; }
                                    if ($isEdit)   { $badgeClass = 'bg-warning text-dark'; $icon = 'bi-pencil-fill'; }
                                    if ($isHapus)  { $badgeClass = 'bg-danger'; $icon = 'bi-trash-fill'; }
                                    if ($isOpname) { $badgeClass = 'bg-info text-dark'; $icon = 'bi-clipboard-check-fill'; }

                                    $subject   = $log->subject_type ? class_basename($log->subject_type) : '-';
                                @endphp
                                <tr>
                                    <td>{{ $logs->firstItem() + $index }}</td>
                                    <td>
                                        <span class="badge {{ $badgeClass }} me-1">
                                            <i class="bi {{ $icon }}"></i>
                                        </span>
                                        {{ $log->description }}
                                    </td>
                                    <td>
                                        @if ($log->causer)
                                            <i class="bi bi-person-fill text-muted me-1"></i>
                                            {{ $log->causer->name }}
                                        @else
                                            <span class="text-muted">Sistem</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $subject }}</span>
                                    </td>
                                    <td class="text-muted" style="font-size:0.85rem;">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-main-layout>
