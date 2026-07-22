<x-main-layout title-page="User">
    <x-slot name="header">Manajemen Pengguna</x-slot>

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
            @include('user.partials.toolbar')
            <div class="table-responsive mt-3">
                @include('user.partials.list-user')
            </div>
            <div class="mt-4">
                {{ $user->links() }}
            </div>
        </div>
    </div>
</x-main-layout>
