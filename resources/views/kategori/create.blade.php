<x-main-layout title-page="Tambah Kategori">
    <x-slot name="header">Tambah Kategori</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Form Tambah Kategori</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Masukkan nama kategori barang baru.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                @include('kategori.partials._form')
            </form>
        </div>
    </div>
</x-main-layout>
