<x-main-layout title-page="Barang">
    <x-slot name="header">Manajemen Barang</x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @include('barang.partials.toolbar')
            <div class="table-responsive mt-3">
                @include('barang.partials.list-barang')
            </div>
            <div class="mt-4">
                {{ $barang->links() }}
            </div>
        </div>
    </div>
</x-main-layout>
