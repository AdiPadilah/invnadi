<x-main-layout title-page="Edit Barang">
    <x-slot name="header">Edit Barang</x-slot>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-1">Edit Data Barang</h5>
                <p class="mb-0" style="font-size:0.8rem; color:#94a3b8; font-weight:400;">
                    Perbarui informasi barang di bawah ini, lalu simpan perubahannya.
                </p>
            </div>
            <i class="bi bi-pencil-square" style="font-size:1.5rem; color:#e0e7ff;"></i>
        </div>
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('barang.partials._form', ['update' => true])
            </form>
        </div>
    </div>
</x-main-layout>
