<x-main-layout title-page="Edit Kategori">
    <x-slot name="header">Edit Kategori</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Data Kategori</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Perbarui nama kategori barang.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('kategori.partials._form', ['update' => true])
            </form>
        </div>
    </div>
</x-main-layout>
