<x-main-layout title-page="Lokasi">
    <x-slot name="header">Manajemen Lokasi</x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @include('lokasi.partials.toolbar')
            <div class="table-responsive mt-3">
                @include('lokasi.partials.list-lokasi')
            </div>
            <div class="mt-4">
                {{ $lokasi->links() }}
            </div>
        </div>
    </div>
</x-main-layout>
