@props(['href', 'type'])

@switch($type)
    @case('show')
        <a href="{{ $href }}" class="btn btn-sm btn-info" title="Lihat Detail">
            <i class="bi bi-eye"></i>
        </a>
    @break

    @case('edit')
        <a href="{{ $href }}" class="btn btn-sm btn-warning" title="Edit">
            <i class="bi bi-pencil"></i>
        </a>
    @break

    @case('delete')
        <button type="button"
                data-url="{{ $href }}"
                class="btn btn-sm btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#deleteModal"
                title="Hapus">
            <i class="bi bi-trash"></i>
        </button>
    @break
@endswitch
