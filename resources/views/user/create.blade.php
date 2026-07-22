<x-main-layout title-page="Tambah User">
    <x-slot name="header">Tambah Pengguna</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Form Tambah Pengguna</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Isi data pengguna baru yang akan ditambahkan ke sistem.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                @include('user.partials._form')
            </form>
        </div>
    </div>
</x-main-layout>
