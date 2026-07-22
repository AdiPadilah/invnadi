<x-main-layout title-page="Edit Lokasi">
    <x-slot name="header">Edit Lokasi</x-slot>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-1">Edit Data Lokasi</h5>
            <p class="mb-0" style="font-size:0.8rem;color:#94a3b8;font-weight:400;">Perbarui nama lokasi penyimpanan barang.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('lokasi.partials._form', ['update' => true])
            </form>
        </div>
    </div>
</x-main-layout>
