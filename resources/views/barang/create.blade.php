<x-main-layout title-page="Tambah Barang">
    <x-slot name="header">Tambah Barang</x-slot>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-1">Form Tambah Barang</h5>
                <p class="mb-0" style="font-size:0.8rem; color:#94a3b8; font-weight:400;">
                    Lengkapi semua field yang tersedia dengan data barang yang akan ditambahkan.
                </p>
            </div>
            <i class="bi bi-box-seam-fill" style="font-size:1.5rem; color:#e0e7ff;"></i>
        </div>
        <div class="card-body">
            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('barang.partials._form')
            </form>
        </div>
    </div>
</x-main-layout>
