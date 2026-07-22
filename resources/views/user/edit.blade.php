<x-main-layout title-page="Edit User">
    <x-slot name="header">Edit Pengguna</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Data Pengguna</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Perbarui informasi akun pengguna.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('user.partials._form', ['update' => true])
            </form>
        </div>
    </div>
</x-main-layout>
