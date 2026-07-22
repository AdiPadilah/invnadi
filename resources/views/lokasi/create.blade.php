<x-main-layout title-page="Tambah Lokasi">
    <x-slot name="header">Tambah Lokasi</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Form Tambah Lokasi</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Masukkan nama lokasi penyimpanan barang baru.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('lokasi.store') }}" method="POST">
                @csrf
                @include('lokasi.partials._form')
            </form>
        </div>
    </div>
</x-main-layout>
