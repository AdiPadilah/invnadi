<div class="row mb-3">
    <x-form-input label="Nama Kategori" name="nama_kategori" :value="$kategori->nama_kategori" />
</div>

<div class="mt-4">
    <x-primary-button class="btn btn-primary me-2">
        {{ isset($update) ? __('Update') : __('Simpan') }}
    </x-primary-button>
    
    <x-tombol-kembali href="{{ route('kategori.index') }}" />
</div>
